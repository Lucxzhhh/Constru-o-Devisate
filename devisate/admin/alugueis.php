<?php
require __DIR__ . '/../funcoes.php';
exigirLogin();

$statusLista = statusAluguel();

// ---------- UPDATE do status / DELETE ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    $id = (int) ($_POST['id'] ?? 0);

    if (($_POST['acao'] ?? '') === 'excluir') {
        $pdo->prepare('DELETE FROM aluguel WHERE id_aluguel = ?')->execute([$id]);
        flash("Aluguel #$id excluído.");
    } else {
        $novo = $_POST['status'] ?? '';
        if (isset($statusLista[$novo])) {
            $pdo->prepare('UPDATE aluguel SET status = ? WHERE id_aluguel = ?')->execute([$novo, $id]);
            flash("Aluguel #$id: " . $statusLista[$novo] . '.');
        }
    }
    redirecionar('admin/alugueis.php' . (!empty($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
}

// ---------- READ (com filtro por status) ----------
$filtro = $_GET['status'] ?? '';
$sql = 'SELECT a.*, c.nome AS cliente, c.telefone, e.nome AS equipamento
          FROM aluguel a
          JOIN cliente c USING (id_cliente)
          JOIN equipamento e USING (id_equipamento)';
$params = [];
if (isset($statusLista[$filtro])) {
    $sql .= ' WHERE a.status = ?';
    $params[] = $filtro;
}
$sql .= ' ORDER BY a.data_inicio DESC, a.id_aluguel DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$lista = $stmt->fetchAll();
$hoje  = date('Y-m-d');

$titulo = 'Aluguéis';
$pagina = 'alugueis';
require __DIR__ . '/topo.php';
?>
<div class="row" style="justify-content:space-between;flex-wrap:wrap">
    <h2 class="titulo-pagina">Aluguéis</h2>
    <a class="btn" href="<?= url('admin/equipamento_form.php?tipo=aluguel') ?>">+ Nova máquina para aluguel</a>
</div>

<div class="abas" style="margin-top:0">
    <a href="<?= url('admin/alugueis.php') ?>" class="<?= $filtro === '' ? 'on' : '' ?>">Todos</a>
    <?php foreach ($statusLista as $chave => $nome): ?>
        <a href="<?= url('admin/alugueis.php?status=' . $chave) ?>" class="<?= $filtro === $chave ? 'on' : '' ?>"><?= e($nome) ?></a>
    <?php endforeach; ?>
</div>

<div class="card tabela-wrap" style="margin-top:14px">
    <table class="tabela">
        <tr><th>Nº</th><th>Equipamento</th><th>Cliente</th><th>Retirada</th><th>Devolução</th><th>Total</th><th>Situação</th><th>Ações</th></tr>
        <?php foreach ($lista as $a): ?>
            <?php $atrasado = $a['status'] === 'em_uso' && $a['data_fim'] < $hoje; ?>
            <tr>
                <td>#<?= $a['id_aluguel'] ?></td>
                <td><?= e($a['equipamento']) ?> × <?= (int) $a['quantidade'] ?></td>
                <td><?= e($a['cliente']) ?><br><span class="mut pequeno"><?= e($a['telefone']) ?></span></td>
                <td><?= date('d/m/Y', strtotime($a['data_inicio'])) ?></td>
                <td><?= date('d/m/Y', strtotime($a['data_fim'])) ?> <span class="mut pequeno">(<?= (int) $a['dias'] ?> dia(s))</span></td>
                <td><?= dinheiro($a['valor_total']) ?></td>
                <td><span class="badge <?= $atrasado ? 'atrasado' : e($a['status']) ?>"><?= $atrasado ? 'Atrasado' : e($statusLista[$a['status']]) ?></span></td>
                <td class="acoes">
                    <form method="post">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="id" value="<?= $a['id_aluguel'] ?>">
                        <select name="status">
                            <?php foreach ($statusLista as $chave => $nome): ?>
                                <option value="<?= $chave ?>" <?= $chave === $a['status'] ? 'selected' : '' ?>><?= e($nome) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn fantasma s">Salvar</button>
                    </form>
                    <form method="post" onsubmit="return confirm('Excluir o aluguel #<?= $a['id_aluguel'] ?>?')">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="id" value="<?= $a['id_aluguel'] ?>">
                        <input type="hidden" name="acao" value="excluir">
                        <button class="btn perigo s">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$lista): ?><tr><td colspan="8" class="mut">Nenhum aluguel encontrado.</td></tr><?php endif; ?>
    </table>
</div>
<p class="mut pequeno" style="margin-top:10px">
    Reservado e retirado seguram as unidades da frota nesses dias. Ao marcar como devolvido ou cancelado, as unidades voltam a ficar livres.
</p>
<?php require __DIR__ . '/rodape.php'; ?>
