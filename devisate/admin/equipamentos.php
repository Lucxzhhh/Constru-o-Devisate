<?php
require __DIR__ . '/../funcoes.php';
exigirLogin();

// ---------- DELETE ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    $id = (int) ($_POST['id'] ?? 0);

    $stmt = $pdo->prepare('SELECT imagem FROM equipamento WHERE id_equipamento = ?');
    $stmt->execute([$id]);
    $imagem = $stmt->fetchColumn();

    try {
        $pdo->prepare('DELETE FROM equipamento WHERE id_equipamento = ?')->execute([$id]);
        apagarImagem($imagem ?: null);
        flash('Equipamento excluído.');
    } catch (PDOException $e) {
        // chave estrangeira: o equipamento tem aluguéis registrados
        flash('Não é possível excluir: este equipamento tem aluguéis registrados. Se não quiser mais alugá-lo, coloque a quantidade em 0.', 'erro');
    }
    redirecionar('admin/equipamentos.php');
}

// ---------- READ (com busca) ----------
$busca = trim($_GET['q'] ?? '');
$stmt = $pdo->prepare('SELECT * FROM equipamento WHERE nome LIKE ? OR marca LIKE ? OR classe LIKE ? ORDER BY id_equipamento DESC');
$stmt->execute(["%$busca%", "%$busca%", "%$busca%"]);
$lista = $stmt->fetchAll();

$titulo = 'Equipamentos';
$pagina = 'equipamentos';
require __DIR__ . '/topo.php';
?>
<div class="row" style="justify-content:space-between;flex-wrap:wrap">
    <h2 class="titulo-pagina">Equipamentos</h2>
    <a class="btn" href="<?= url('admin/equipamento_form.php') ?>">+ Novo equipamento</a>
</div>

<form class="barra" method="get">
    <input type="search" name="q" value="<?= e($busca) ?>" placeholder="Buscar por nome, marca ou classe...">
    <button class="btn s">Buscar</button>
</form>

<div class="card tabela-wrap">
    <table class="tabela">
        <tr><th></th><th>ID</th><th>Nome</th><th>Tipo</th><th>Marca</th><th>Classe</th><th>Qtd.</th><th>Valor</th><th>Ações</th></tr>
        <?php foreach ($lista as $p): ?>
            <tr>
                <td><?= htmlImagem($p, 'miniatura') ?></td>
                <td><?= $p['id_equipamento'] ?></td>
                <td><?= e($p['nome']) ?></td>
                <td><span class="badge"><?= eAluguel($p) ? 'Aluguel' : 'Venda' ?></span></td>
                <td><?= e($p['marca']) ?></td>
                <td><?= e($p['classe']) ?></td>
                <td><span class="badge <?= (int) $p['quantidade'] <= 0 ? 'zerado' : ((int) $p['quantidade'] <= 5 ? 'baixo' : '') ?>"><?= (int) $p['quantidade'] ?></span></td>
                <td><?= dinheiro($p['valor']) ?><?= eAluguel($p) ? ' /dia' : '' ?></td>
                <td class="acoes">
                    <a class="btn fantasma s" href="<?= url('admin/equipamento_form.php?id=' . $p['id_equipamento']) ?>">Editar</a>
                    <form method="post" onsubmit="return confirm('Excluir &quot;<?= e(addslashes($p['nome'])) ?>&quot;?')">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="id" value="<?= $p['id_equipamento'] ?>">
                        <button class="btn perigo s">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$lista): ?><tr><td colspan="9" class="mut">Nenhum equipamento encontrado.</td></tr><?php endif; ?>
    </table>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
