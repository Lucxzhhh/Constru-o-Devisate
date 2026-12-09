<?php
require __DIR__ . '/../funcoes.php';
exigirLogin();

// ---------- DELETE ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    try {
        $pdo->prepare('DELETE FROM cliente WHERE id_cliente = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('Cliente excluído.');
    } catch (PDOException $e) {
        // chave estrangeira: o cliente tem pedidos/aluguéis e o banco não deixa apagar
        flash('Não é possível excluir: este cliente possui pedidos ou aluguéis. Exclua-os primeiro.', 'erro');
    }
    redirecionar('admin/clientes.php');
}

// ---------- READ ----------
$busca = trim($_GET['q'] ?? '');
$stmt = $pdo->prepare(
    'SELECT c.*, (SELECT COUNT(*) FROM pedido p WHERE p.id_cliente = c.id_cliente) AS pedidos,
            (SELECT COUNT(*) FROM aluguel a WHERE a.id_cliente = c.id_cliente) AS alugueis
       FROM cliente c WHERE c.nome LIKE ? OR c.email LIKE ? OR c.cidade LIKE ? ORDER BY c.id_cliente DESC'
);
$stmt->execute(["%$busca%", "%$busca%", "%$busca%"]);
$lista = $stmt->fetchAll();

$titulo = 'Clientes';
$pagina = 'clientes';
require __DIR__ . '/topo.php';
?>
<div class="row" style="justify-content:space-between;flex-wrap:wrap">
    <h2 class="titulo-pagina">Clientes</h2>
    <a class="btn" href="<?= url('admin/cliente_form.php') ?>">+ Novo cliente</a>
</div>

<form class="barra" method="get">
    <input type="search" name="q" value="<?= e($busca) ?>" placeholder="Buscar por nome, e-mail ou cidade...">
    <button class="btn s">Buscar</button>
</form>

<div class="card tabela-wrap">
    <table class="tabela">
        <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Cidade/UF</th><th>Pedidos</th><th>Aluguéis</th><th>Ações</th></tr>
        <?php foreach ($lista as $c): ?>
            <tr>
                <td><?= $c['id_cliente'] ?></td>
                <td><?= e($c['nome']) ?></td>
                <td><?= e($c['email']) ?></td>
                <td><?= e($c['telefone']) ?></td>
                <td><?= e($c['cidade']) ?>/<?= e($c['estado']) ?></td>
                <td><?= (int) $c['pedidos'] ?></td>
                <td><?= (int) $c['alugueis'] ?></td>
                <td class="acoes">
                    <a class="btn fantasma s" href="<?= url('admin/cliente_form.php?id=' . $c['id_cliente']) ?>">Editar</a>
                    <form method="post" onsubmit="return confirm('Excluir este cliente?')">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="id" value="<?= $c['id_cliente'] ?>">
                        <button class="btn perigo s">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$lista): ?><tr><td colspan="8" class="mut">Nenhum cliente encontrado.</td></tr><?php endif; ?>
    </table>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
