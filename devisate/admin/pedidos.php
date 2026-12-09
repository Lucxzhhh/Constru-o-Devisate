<?php
require __DIR__ . '/../funcoes.php';
exigirLogin();

// ---------- DELETE (apaga os itens, o pedido e as "fotos" de produto ligadas a ele) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT id_produtoc FROM itens_pedido WHERE id_pedido = ?');
        $stmt->execute([$id]);
        $idsProdC = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $pdo->prepare('DELETE FROM itens_pedido WHERE id_pedido = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM pedido WHERE id_pedido = ?')->execute([$id]);
        foreach ($idsProdC as $idp) {
            $pdo->prepare('DELETE FROM produto_cliente WHERE id_produtoc = ?')->execute([$idp]);
        }
        $pdo->commit();
        flash("Pedido #$id excluído. (O estoque não é devolvido automaticamente.)");
    } catch (PDOException $e) {
        $pdo->rollBack();
        flash('Não foi possível excluir o pedido.', 'erro');
    }
    redirecionar('admin/pedidos.php');
}

$lista = $pdo->query(
    'SELECT p.id_pedido, p.data_pedido, p.valor_total, c.nome,
            (SELECT COALESCE(SUM(quantidade),0) FROM itens_pedido i WHERE i.id_pedido = p.id_pedido) AS itens
       FROM pedido p JOIN cliente c USING (id_cliente) ORDER BY p.data_pedido DESC'
)->fetchAll();

$titulo = 'Pedidos';
$pagina = 'pedidos';
require __DIR__ . '/topo.php';
?>
<h2 class="titulo-pagina">Pedidos</h2>
<div class="card tabela-wrap">
    <table class="tabela">
        <tr><th>Pedido</th><th>Cliente</th><th>Data</th><th>Itens</th><th>Total</th><th>Ações</th></tr>
        <?php foreach ($lista as $p): ?>
            <tr>
                <td>#<?= $p['id_pedido'] ?></td>
                <td><?= e($p['nome']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($p['data_pedido'])) ?></td>
                <td><?= (int) $p['itens'] ?></td>
                <td><?= dinheiro($p['valor_total']) ?></td>
                <td class="acoes">
                    <a class="btn fantasma s" href="<?= url('admin/pedido.php?id=' . $p['id_pedido']) ?>">Ver</a>
                    <form method="post" onsubmit="return confirm('Excluir o pedido #<?= $p['id_pedido'] ?>?')">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="id" value="<?= $p['id_pedido'] ?>">
                        <button class="btn perigo s">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$lista): ?><tr><td colspan="6" class="mut">Nenhum pedido ainda.</td></tr><?php endif; ?>
    </table>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
