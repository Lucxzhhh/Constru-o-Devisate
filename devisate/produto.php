<?php
require __DIR__ . '/funcoes.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM equipamento WHERE id_equipamento = ?');
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    flash('Produto não encontrado.', 'erro');
    redirecionar('catalogo.php');
}

$aluguel = eAluguel($p);
$titulo  = $p['nome'];
$pagina  = $aluguel ? 'aluguel' : 'catalogo';
$estoque = (int) $p['quantidade'];
$voltar  = $aluguel ? 'catalogo.php?tipo=aluguel' : 'catalogo.php?tipo=venda';
require __DIR__ . '/topo.php';
?>
<div class="w sec" style="padding-top:24px">
    <a class="btn o s" href="<?= url($voltar) ?>">← Voltar</a>
    <p class="mut pequeno" style="margin:14px 0 10px">
        <?= $aluguel ? 'Aluguel' : 'Catálogo' ?> › <?= e($p['classe']) ?> › <?= e($p['nome']) ?>
    </p>

    <div class="g g2 split" style="gap:28px">
        <div class="img-wrap"><?= htmlImagem($p, 'img-grande') ?></div>

        <div>
            <p class="cat"><?= e($p['classe']) ?></p>
            <h2 style="margin:6px 0"><?= e($p['nome']) ?></h2>
            <p class="mut">Marca: <?= e($p['marca'] ?: '—') ?></p>
            <p class="mut" style="margin:12px 0"><?= nl2br(e($p['descricao'] ?: 'Sem descrição cadastrada.')) ?></p>

            <?php if ($aluguel): ?>
                <!-- ===== Equipamento para ALUGAR ===== -->
                <div class="card">
                    <div class="preco-grande"><?= dinheiro($p['valor']) ?> <small>por dia</small></div>
                    <p class="mut pequeno"><?= $estoque > 0 ? "$estoque unidade(s) na frota" : 'Equipamento indisponível' ?></p>

                    <?php if ($estoque > 0): ?>
                        <a class="btn btn-bloco" style="margin-top:14px" href="<?= url("alugar.php?id=$id") ?>">Alugar este equipamento</a>
                    <?php else: ?>
                        <button class="btn btn-bloco" style="margin-top:14px" disabled>Indisponível</button>
                    <?php endif; ?>

                    <ul class="passos">
                        <li>Escolha o dia da retirada e o dia da devolução.</li>
                        <li>Retire na loja e pague na retirada.</li>
                        <li>Aluguel de 1 a <?= ALUGUEL_MAX_DIAS ?> dias.</li>
                    </ul>
                </div>
            <?php else: ?>
                <!-- ===== Produto para COMPRAR ===== -->
                <div class="card">
                    <div class="preco-grande"><?= dinheiro($p['valor']) ?></div>
                    <p class="mut pequeno">
                        <?= $estoque > 0 ? "$estoque unidade(s) em estoque" : 'Produto esgotado' ?>
                    </p>

                    <?php if ($estoque > 0): ?>
                        <div class="row" style="margin:14px 0">
                            <span class="mut">Quantidade</span>
                            <div class="qty">
                                <button type="button" onclick="mudarQtd(-1)">−</button>
                                <input id="qtd" type="number" value="1" min="1" max="<?= $estoque ?>">
                                <button type="button" onclick="mudarQtd(1)">+</button>
                            </div>
                        </div>
                        <button class="btn btn-bloco" data-add
                            data-id="<?= $id ?>"
                            data-nome="<?= e($p['nome']) ?>"
                            data-preco="<?= e($p['valor']) ?>"
                            data-imagem="<?= e($p['imagem'] ? url($p['imagem']) : '') ?>"
                            data-max="<?= $estoque ?>">Adicionar ao carrinho</button>
                    <?php else: ?>
                        <button class="btn btn-bloco" disabled>Esgotado</button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script>
    // Botões + e − da quantidade (respeitam o estoque)
    function mudarQtd(delta) {
        const campo = document.getElementById("qtd");
        const max = Number(campo.max);
        campo.value = Math.max(1, Math.min(max, (parseInt(campo.value) || 1) + delta));
    }
</script>
<?php require __DIR__ . '/rodape.php'; ?>
