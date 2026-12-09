<?php
require __DIR__ . '/../funcoes.php';
exigirLogin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT p.*, c.nome, c.email, c.telefone, c.cidade, c.estado, c.cep FROM pedido p JOIN cliente c USING (id_cliente) WHERE p.id_pedido = ?');
$stmt->execute([$id]);
$pedido = $stmt->fetch();
if (!$pedido) {
    flash('Pedido não encontrado.', 'erro');
    redirecionar('admin/pedidos.php');
}

$stmt = $pdo->prepare('SELECT i.quantidade, i.preco_unitario, pc.nome, pc.classe FROM itens_pedido i JOIN produto_cliente pc USING (id_produtoc) WHERE i.id_pedido = ?');
$stmt->execute([$id]);
$itens = $stmt->fetchAll();

$titulo = "Pedido #$id";
$pagina = 'pedidos';
require __DIR__ . '/topo.php';
?>
<a class="btn fantasma s" href="<?= url('admin/pedidos.php') ?>">← Pedidos</a>
<h2 class="titulo-pagina" style="margin-top:14px">Pedido #<?= $id ?></h2>

<div class="g g2">
    <div class="card">
        <h3>Cliente</h3>
        <p><?= e($pedido['nome']) ?></p>
        <p class="mut pequeno"><?= e($pedido['email']) ?> · <?= e($pedido['telefone']) ?><br>
            <?= e($pedido['cidade']) ?>/<?= e($pedido['estado']) ?> — CEP <?= e($pedido['cep']) ?></p>
    </div>
    <div class="card">
        <h3>Resumo</h3>
        <p class="mut pequeno">Feito em <?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?></p>
        <p class="preco-grande"><?= dinheiro($pedido['valor_total']) ?></p>
    </div>
</div>

<div class="card tabela-wrap" style="margin-top:14px">
    <table class="tabela">
        <tr><th>Produto</th><th>Classe</th><th>Qtd.</th><th>Unitário</th><th>Subtotal</th></tr>
        <?php foreach ($itens as $i): ?>
            <tr>
                <td><?= e($i['nome']) ?></td><td><?= e($i['classe']) ?></td><td><?= (int) $i['quantidade'] ?></td>
                <td><?= dinheiro($i['preco_unitario']) ?></td><td><?= dinheiro($i['preco_unitario'] * $i['quantidade']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
