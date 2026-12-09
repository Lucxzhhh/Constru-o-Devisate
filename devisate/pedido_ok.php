<?php
require __DIR__ . '/funcoes.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id === 0 || $id !== (int) ($_SESSION['ultimo_pedido'] ?? -1)) {
    redirecionar('index.php');
}

$stmt = $pdo->prepare('SELECT p.*, c.nome AS cliente, c.email FROM pedido p JOIN cliente c USING (id_cliente) WHERE p.id_pedido = ?');
$stmt->execute([$id]);
$pedido = $stmt->fetch();

$stmt = $pdo->prepare('SELECT i.quantidade, i.preco_unitario, pc.nome FROM itens_pedido i JOIN produto_cliente pc USING (id_produtoc) WHERE i.id_pedido = ?');
$stmt->execute([$id]);
$itens = $stmt->fetchAll();

$titulo = 'Pedido confirmado';
$pagina = '';
$limparCarrinho = true;   // o header avisa o JS para esvaziar o carrinho
require __DIR__ . '/topo.php';
?>
<div class="w sec" style="max-width:640px">
    <p class="ac">✔ Pedido realizado</p>
    <h2>Obrigado, <?= e(explode(' ', $pedido['cliente'])[0]) ?>!</h2>
    <p class="mut" style="margin:8px 0 18px">Pedido nº <b><?= $id ?></b> registrado em <?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?>.</p>

    <div class="card">
        <?php foreach ($itens as $i): ?>
            <div class="row linha-item">
                <span><?= e($i['nome']) ?> × <?= (int) $i['quantidade'] ?></span>
                <b><?= dinheiro($i['preco_unitario'] * $i['quantidade']) ?></b>
            </div>
        <?php endforeach; ?>
        <div class="resumo-total"><b>Total</b><b class="ac"><?= dinheiro($pedido['valor_total']) ?></b></div>
    </div>
    <p style="margin-top:18px"><a class="btn" href="<?= url('catalogo.php') ?>">Continuar comprando</a></p>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
