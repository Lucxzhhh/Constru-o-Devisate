<?php
require __DIR__ . '/../funcoes.php';
exigirLogin();

// Se veio ?id=... é edição; senão é cadastro novo
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$equip = null;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM equipamento WHERE id_equipamento = ?');
    $stmt->execute([$id]);
    $equip = $stmt->fetch();
    if (!$equip) {
        flash('Equipamento não encontrado.', 'erro');
        redirecionar('admin/equipamentos.php');
    }
}

$erros = [];
$dados = $equip ?: ['nome' => '', 'quantidade' => 0, 'marca' => '', 'valor' => '', 'descricao' => '', 'classe' => '', 'imagem' => null, 'tipo' => $_GET['tipo'] ?? 'venda'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    $dados = [
        'nome'       => trim($_POST['nome'] ?? ''),
        'quantidade' => trim($_POST['quantidade'] ?? ''),
        'marca'      => trim($_POST['marca'] ?? ''),
        'valor'      => trim($_POST['valor'] ?? ''),
        'descricao'  => trim($_POST['descricao'] ?? ''),
        'classe'     => trim($_POST['classe'] ?? ''),
        'tipo'       => ($_POST['tipo'] ?? '') === 'aluguel' ? 'aluguel' : 'venda',
        'imagem'     => $equip['imagem'] ?? null,
    ];

    if ($dados['nome'] === '' || mb_strlen($dados['nome']) > 100)  $erros[] = 'Nome é obrigatório (até 100 letras).';
    if (!ctype_digit($dados['quantidade']))                        $erros[] = 'Quantidade deve ser um número inteiro (0 ou mais).';
    if (decimal($dados['valor']) <= 0 || decimal($dados['valor']) > 99999999) $erros[] = 'Informe um valor maior que zero.';
    if (mb_strlen($dados['marca']) > 100 || mb_strlen($dados['classe']) > 100) $erros[] = 'Marca e classe aceitam até 100 letras.';
    if (mb_strlen($dados['descricao']) > 255)                      $erros[] = 'Descrição aceita até 255 letras.';

    $novaImagem = salvarImagem($_FILES['imagem'] ?? [], $erroImg);
    if ($erroImg) $erros[] = $erroImg;

    if (!$erros) {
        $valores = [$dados['nome'], (int) $dados['quantidade'], $dados['marca'], decimal($dados['valor']), $dados['descricao'], $dados['classe'], $dados['tipo']];

        if ($novaImagem) {                       // trocou a foto: apaga a antiga
            apagarImagem($equip['imagem'] ?? null);
            $dados['imagem'] = $novaImagem;
        }

        if ($equip) {                            // UPDATE
            $pdo->prepare('UPDATE equipamento SET nome=?, quantidade=?, marca=?, valor=?, descricao=?, classe=?, tipo=?, imagem=? WHERE id_equipamento=?')
                ->execute([...$valores, $dados['imagem'], $id]);
            flash('Equipamento atualizado.');
        } else {                                 // INSERT
            $pdo->prepare('INSERT INTO equipamento (nome, quantidade, marca, valor, descricao, classe, tipo, imagem) VALUES (?,?,?,?,?,?,?,?)')
                ->execute([...$valores, $dados['imagem']]);
            flash('Equipamento cadastrado.');
        }
        redirecionar('admin/equipamentos.php');
    }
}

$classes = $pdo->query("SELECT DISTINCT classe FROM equipamento WHERE classe <> '' ORDER BY classe")->fetchAll(PDO::FETCH_COLUMN);
$titulo = $equip ? 'Editar equipamento' : 'Novo equipamento';
$pagina = 'equipamentos';
require __DIR__ . '/topo.php';
?>
<h2 class="titulo-pagina"><?= e($titulo) ?></h2>

<?php foreach ($erros as $erro): ?><div class="flash erro"><?= e($erro) ?></div><?php endforeach; ?>

<form class="card form-card" method="post" enctype="multipart/form-data">
    <?= campoCsrf() ?>
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="form-grid">
        <div class="full">
            <label>Este equipamento é para...</label>
            <select name="tipo" id="tipo">
                <option value="venda" <?= $dados['tipo'] === 'venda' ? 'selected' : '' ?>>Venda (o cliente compra)</option>
                <option value="aluguel" <?= $dados['tipo'] === 'aluguel' ? 'selected' : '' ?>>Aluguel (o cliente aluga por dia)</option>
            </select>
        </div>
        <div class="full"><label>Nome *</label><input name="nome" value="<?= e($dados['nome']) ?>" required maxlength="100"></div>
        <div><label>Marca</label><input name="marca" value="<?= e($dados['marca']) ?>" maxlength="100"></div>
        <div>
            <label>Classe (categoria)</label>
            <input name="classe" value="<?= e($dados['classe']) ?>" maxlength="100" list="classes">
            <datalist id="classes"><?php foreach ($classes as $c) echo '<option value="' . e($c) . '">'; ?></datalist>
        </div>
        <div><label id="rotulo-valor">Valor (R$) *</label><input name="valor" value="<?= e($dados['valor']) ?>" required placeholder="349,90"></div>
        <div><label id="rotulo-qtd">Quantidade em estoque *</label><input type="number" name="quantidade" min="0" value="<?= e($dados['quantidade']) ?>" required></div>
        <div class="full"><label>Descrição</label><textarea name="descricao" rows="3" maxlength="255"><?= e($dados['descricao']) ?></textarea></div>
        <div class="full">
            <label>Imagem (JPG, PNG, WEBP ou GIF, até 3 MB)</label>
            <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp,image/gif">
            <?php if (!empty($dados['imagem'])): ?>
                <img class="preview-img" src="<?= e(url($dados['imagem'])) ?>" alt="Imagem atual">
            <?php endif; ?>
        </div>
    </div>

    <div class="row" style="margin-top:18px">
        <button class="btn"><?= $equip ? 'Salvar alterações' : 'Cadastrar' ?></button>
        <a class="btn fantasma" href="<?= url('admin/equipamentos.php') ?>">Cancelar</a>
    </div>
</form>
<script>
    // Os rótulos mudam conforme o tipo escolhido
    const tipo = document.getElementById("tipo");
    function ajustarRotulos() {
        const aluguel = tipo.value === "aluguel";
        document.getElementById("rotulo-valor").textContent = aluguel ? "Valor da diária (R$) *" : "Valor (R$) *";
        document.getElementById("rotulo-qtd").textContent = aluguel ? "Unidades disponíveis para alugar *" : "Quantidade em estoque *";
    }
    tipo.addEventListener("change", ajustarRotulos);
    ajustarRotulos();
</script>
<?php require __DIR__ . '/rodape.php'; ?>
