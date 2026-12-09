<?php
require __DIR__ . '/funcoes.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id === 0 || $id !== (int) ($_SESSION['ultimo_aluguel'] ?? -1)) {
    redirecionar('index.php');
}

$stmt = $pdo->prepare(
    'SELECT a.*, c.nome AS cliente, e.nome AS equipamento
       FROM aluguel a
       JOIN cliente c USING (id_cliente)
       JOIN equipamento e USING (id_equipamento)
      WHERE a.id_aluguel = ?'
);
$stmt->execute([$id]);
$a = $stmt->fetch();

$titulo = 'Aluguel confirmado';
$pagina = '';
require __DIR__ . '/topo.php';
?>
<div class="w sec" style="max-width:640px">
    <p class="ac">✔ Aluguel reservado</p>
    <h2>Obrigado, <?= e(explode(' ', $a['cliente'])[0]) ?>!</h2>
    <p class="mut" style="margin:8px 0 18px">Reserva nº <b><?= $id ?></b> registrada em <?= date('d/m/Y H:i', strtotime($a['data_pedido'])) ?>.</p>

    <div class="card">
        <div class="row linha-item"><span>Equipamento</span><b><?= e($a['equipamento']) ?> × <?= (int) $a['quantidade'] ?></b></div>
        <div class="row linha-item"><span>Retirada</span><b><?= date('d/m/Y', strtotime($a['data_inicio'])) ?></b></div>
        <div class="row linha-item"><span>Devolução</span><b><?= date('d/m/Y', strtotime($a['data_fim'])) ?></b></div>
        <div class="row linha-item"><span>Diária</span><b><?= dinheiro($a['valor_diaria']) ?> × <?= (int) $a['dias'] ?> dia(s)</b></div>
        <div class="resumo-total"><b>Total</b><b class="ac"><?= dinheiro($a['valor_total']) ?></b></div>
    </div>
    <p class="mut" style="margin-top:14px">Retire o equipamento na loja no dia combinado e pague na retirada. Dúvidas? Fale com a gente pelo <a class="ac" href="<?= url('contato.php') ?>">contato</a>.</p>
    <p style="margin-top:18px"><a class="btn" href="<?= url('catalogo.php?tipo=aluguel') ?>">Ver outras máquinas</a></p>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
