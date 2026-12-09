<?php
require __DIR__ . '/funcoes.php';

$titulo = 'Carrinho';
$pagina = 'carrinho';
require __DIR__ . '/topo.php';
?>
<div class="w sec" style="padding-top:30px">
    <h2 class="titulo-pagina">Carrinho</h2>

    <div class="layout-carrinho">
        <div class="card" id="carrinho-lista"></div>

        <!-- Os dados do cliente viram um registro na tabela "cliente" -->
        <form class="card" id="form-checkout" method="post" action="<?= url('finalizar.php') ?>">
            <h3>Finalizar pedido</h3>
            <?= campoCsrf() ?>
            <input type="hidden" name="itens" id="campo-itens">

            <label>Nome completo *</label>
            <input name="nome" required maxlength="120">

            <div class="form-grid">
                <div><label>Data de nascimento *</label><input type="date" name="data_nascimento" required></div>
                <div><label>Telefone</label><input name="telefone" maxlength="15" placeholder="11999998888"></div>
            </div>

            <label>E-mail *</label>
            <input type="email" name="email" required maxlength="255">

            <div class="form-grid">
                <div><label>CEP * (8 números)</label><input name="cep" required maxlength="9" placeholder="01310100"></div>
                <div><label>Estado * (UF)</label><input name="estado" required maxlength="2" placeholder="SP" style="text-transform:uppercase"></div>
            </div>

            <label>Cidade *</label>
            <input name="cidade" required maxlength="35">

            <div class="resumo-total"><b>Total</b><b class="ac" id="total-carrinho">R$ 0,00</b></div>
            <button class="btn btn-bloco">Confirmar pedido</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
