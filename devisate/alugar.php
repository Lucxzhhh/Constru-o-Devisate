<?php
// Formulário de aluguel de um equipamento (tipo = 'aluguel').
// Grava: cliente + aluguel, depois de conferir se há unidades livres nos dias escolhidos.
require __DIR__ . '/funcoes.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM equipamento WHERE id_equipamento = ? AND tipo = 'aluguel'");
$stmt->execute([$id]);
$equip = $stmt->fetch();

if (!$equip) {
    flash('Equipamento para aluguel não encontrado.', 'erro');
    redirecionar('catalogo.php?tipo=aluguel');
}

$hoje  = date('Y-m-d');
$erros = [];
$dados = [
    'data_inicio' => '', 'data_fim' => '', 'quantidade' => 1,
    'nome' => '', 'data_nascimento' => '', 'email' => '', 'telefone' => '', 'cep' => '', 'cidade' => '', 'estado' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();

    // ---------- 1) Confere o que veio do formulário ----------
    $cliente    = lerCliente($_POST, $erros);
    $inicio     = trim($_POST['data_inicio'] ?? '');
    $fim        = trim($_POST['data_fim'] ?? '');
    $quantidade = (int) ($_POST['quantidade'] ?? 0);
    $dados      = array_merge($cliente, ['data_inicio' => $inicio, 'data_fim' => $fim, 'quantidade' => $quantidade]);

    $datasOk = dataValida($inicio) && dataValida($fim);
    if (!$datasOk)                                    $erros[] = 'Escolha as datas de retirada e de devolução.';
    elseif ($inicio < $hoje)                          $erros[] = 'A retirada não pode ser em uma data passada.';
    elseif ($fim < $inicio)                           $erros[] = 'A devolução deve ser depois (ou no mesmo dia) da retirada.';
    elseif (diasAluguel($inicio, $fim) > ALUGUEL_MAX_DIAS) $erros[] = 'O aluguel pode ter no máximo ' . ALUGUEL_MAX_DIAS . ' dias.';
    if ($quantidade < 1)                              $erros[] = 'Informe a quantidade de unidades.';

    // ---------- 2) Grava (transação: ou grava tudo, ou nada) ----------
    if (!$erros) {
        try {
            $pdo->beginTransaction();

            // Trava a linha do equipamento para duas pessoas não reservarem a mesma unidade
            $stmt = $pdo->prepare("SELECT * FROM equipamento WHERE id_equipamento = ? AND tipo = 'aluguel' FOR UPDATE");
            $stmt->execute([$id]);
            $equip = $stmt->fetch();

            $livres = unidadesLivres($pdo, $equip, $inicio, $fim);
            if ($livres < $quantidade) {
                throw new RuntimeException(
                    $livres === 0
                        ? 'Não há unidades livres nesse período. Tente outras datas.'
                        : "Nesse período só há $livres unidade(s) livre(s)."
                );
            }

            $dias  = diasAluguel($inicio, $fim);
            $total = round((float) $equip['valor'] * $dias * $quantidade, 2);

            $idCliente = salvarCliente($pdo, $cliente);
            $pdo->prepare(
                'INSERT INTO aluguel (id_cliente, id_equipamento, quantidade, data_inicio, data_fim, dias, valor_diaria, valor_total)
                 VALUES (?,?,?,?,?,?,?,?)'
            )->execute([$idCliente, $id, $quantidade, $inicio, $fim, $dias, $equip['valor'], $total]);
            $idAluguel = (int) $pdo->lastInsertId();

            $pdo->commit();
            $_SESSION['ultimo_aluguel'] = $idAluguel;   // só quem alugou vê a confirmação
            redirecionar("aluguel_ok.php?id=$idAluguel");
        } catch (RuntimeException $e) {
            $pdo->rollBack();
            $erros[] = $e->getMessage();
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erros[] = 'Não foi possível registrar o aluguel. Tente novamente.';
        }
    }
}

$titulo = 'Alugar ' . $equip['nome'];
$pagina = 'aluguel';
require __DIR__ . '/topo.php';
?>
<div class="w sec" style="padding-top:24px">
    <a class="btn o s" href="<?= url("produto.php?id=$id") ?>">← Voltar</a>
    <h2 class="titulo-pagina" style="margin-top:14px">Alugar equipamento</h2>

    <?php foreach ($erros as $erro): ?><div class="flash erro" style="margin:0 0 10px"><?= e($erro) ?></div><?php endforeach; ?>

    <div class="layout-carrinho">
        <!-- Resumo do equipamento -->
        <div class="card">
            <div style="max-width:320px"><?= htmlImagem($equip, 'img-grande') ?></div>
            <p class="cat" style="margin-top:12px"><?= e($equip['classe']) ?></p>
            <h3><?= e($equip['nome']) ?></h3>
            <p class="mut pequeno"><?= e($equip['marca']) ?></p>
            <p class="preco-grande"><?= dinheiro($equip['valor']) ?> <small>por dia</small></p>
            <ul class="passos">
                <li>Retire na loja e pague na retirada.</li>
                <li>O dia da retirada e o da devolução contam como dias de aluguel.</li>
                <li>No máximo <?= ALUGUEL_MAX_DIAS ?> dias por aluguel.</li>
            </ul>
        </div>

        <form class="card" method="post" id="form-aluguel" data-diaria="<?= e($equip['valor']) ?>">
            <?= campoCsrf() ?>
            <input type="hidden" name="id" value="<?= $id ?>">
            <h3>Período do aluguel</h3>

            <div class="form-grid">
                <div><label>Retirada *</label><input type="date" name="data_inicio" id="data-inicio" min="<?= $hoje ?>" value="<?= e($dados['data_inicio']) ?>" required></div>
                <div><label>Devolução *</label><input type="date" name="data_fim" id="data-fim" min="<?= $hoje ?>" value="<?= e($dados['data_fim']) ?>" required></div>
            </div>
            <label>Quantidade de unidades (até <?= (int) $equip['quantidade'] ?>)</label>
            <input type="number" name="quantidade" id="quantidade" min="1" max="<?= (int) $equip['quantidade'] ?>" value="<?= (int) $dados['quantidade'] ?>" required>

            <div class="resumo-aluguel" id="resumo-aluguel">Escolha as datas para ver o valor.</div>

            <h3 style="margin-top:22px">Seus dados</h3>
            <label>Nome completo *</label>
            <input name="nome" required maxlength="120" value="<?= e($dados['nome']) ?>">

            <div class="form-grid">
                <div><label>Data de nascimento *</label><input type="date" name="data_nascimento" required value="<?= e($dados['data_nascimento']) ?>"></div>
                <div><label>Telefone</label><input name="telefone" maxlength="15" placeholder="11999998888" value="<?= e($dados['telefone']) ?>"></div>
            </div>

            <label>E-mail *</label>
            <input type="email" name="email" required maxlength="255" value="<?= e($dados['email']) ?>">

            <div class="form-grid">
                <div><label>CEP * (8 números)</label><input name="cep" required maxlength="9" placeholder="01310100" value="<?= e($dados['cep']) ?>"></div>
                <div><label>Estado * (UF)</label><input name="estado" required maxlength="2" placeholder="SP" style="text-transform:uppercase" value="<?= e($dados['estado']) ?>"></div>
            </div>

            <label>Cidade *</label>
            <input name="cidade" required maxlength="35" value="<?= e($dados['cidade']) ?>">

            <button class="btn btn-bloco" style="margin-top:18px">Confirmar aluguel</button>
        </form>
    </div>
</div>
<script>
    // Mostra quantos dias e quanto vai custar, enquanto a pessoa escolhe as datas
    const form    = document.getElementById("form-aluguel");
    const inicio  = document.getElementById("data-inicio");
    const fim     = document.getElementById("data-fim");
    const qtd     = document.getElementById("quantidade");
    const resumo  = document.getElementById("resumo-aluguel");
    const diaria  = Number(form.dataset.diaria);
    const maxDias = <?= ALUGUEL_MAX_DIAS ?>;

    function atualizarResumo() {
        if (inicio.value) fim.min = inicio.value;          // devolução nunca antes da retirada
        if (!inicio.value || !fim.value) return;
        const dias = Math.round((new Date(fim.value) - new Date(inicio.value)) / 86400000) + 1;
        if (dias < 1) { resumo.textContent = "A devolução deve ser depois da retirada."; return; }
        if (dias > maxDias) { resumo.textContent = "O máximo é " + maxDias + " dias."; return; }
        const n = Math.max(1, parseInt(qtd.value) || 1);
        const total = (diaria * dias * n).toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
        resumo.innerHTML = dias + " dia(s) × " + n + " unidade(s) = <b>" + total + "</b>";
    }
    [inicio, fim, qtd].forEach((c) => c.addEventListener("input", atualizarResumo));
    atualizarResumo();
</script>
<?php require __DIR__ . '/rodape.php'; ?>
