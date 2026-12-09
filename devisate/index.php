<?php
require __DIR__ . '/funcoes.php';

$titulo = 'Início';
$pagina = 'home';

// Máquinas para alugar, lançamentos para comprar e categorias (campo "classe")
$alugueis   = $pdo->query("SELECT * FROM equipamento WHERE tipo = 'aluguel' ORDER BY id_equipamento DESC LIMIT 4")->fetchAll();
$novidades  = $pdo->query("SELECT * FROM equipamento WHERE tipo = 'venda' ORDER BY id_equipamento DESC LIMIT 4")->fetchAll();
$categorias = $pdo->query(
    "SELECT classe, COUNT(*) AS total FROM equipamento WHERE classe <> '' GROUP BY classe ORDER BY classe LIMIT 4"
)->fetchAll();

// O quadro de fotos do topo só usa máquinas que têm imagem cadastrada
$comFoto = array_values(array_filter($alugueis, fn($a) => !empty($a['imagem'])));

$vantagens = [
    ['Entrega rápida', 'Envio em até 24h para todo o país.'],
    ['Aluguel por dia', 'Retire a máquina na loja e devolva no prazo.'],
    ['Nota fiscal', 'Compra com emissão e garantia.'],
    ['Suporte técnico', 'Especialistas para tirar dúvidas.'],
    ['Troca facilitada', '7 dias para trocar sem burocracia.'],
    ['Pagamento flexível', 'Até 6x sem juros no cartão.'],
];

require __DIR__ . '/topo.php';
?>
<div class="hero">
    <div class="w hero-grid">
        <div>
            <h1>Ferramentas para comprar.<br><span class="ac">Máquinas para alugar.</span></h1>
            <p>Do pequeno reparo à grande obra: compre as ferramentas que você precisa ou alugue betoneira, gerador e outras máquinas por dia.</p>
            <a class="btn" href="<?= url('catalogo.php?tipo=venda') ?>">Ver ferramentas</a>
            <a class="btn o" href="<?= url('catalogo.php?tipo=aluguel') ?>">Alugar máquinas</a>
        </div>
        <?php if (count($comFoto) >= 2): ?>
            <div class="hero-fotos">
                <?php foreach (array_slice($comFoto, 0, 2) as $a) echo htmlImagem($a); ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="faixa">
    <div class="w stats">
        <div><b>28</b>anos</div>
        <div><b>94.000+</b>clientes</div>
        <div><b>98%</b>satisfação</div>
    </div>
</div>

<?php if ($alugueis): ?>
<div class="w sec">
    <div class="topo-secao">
        <h2>Máquinas para <span class="ac">alugar</span></h2>
        <a class="ac" href="<?= url('catalogo.php?tipo=aluguel') ?>">Ver todas</a>
    </div>
    <div class="g g4">
        <?php foreach ($alugueis as $p) echo cardProduto($p); ?>
    </div>
</div>
<?php endif; ?>

<div class="w sec">
    <div class="topo-secao">
        <h2>Lançamentos <span class="ac">no catálogo</span></h2>
        <a class="ac" href="<?= url('catalogo.php?tipo=venda') ?>">Ver todos</a>
    </div>
    <div class="g g4">
        <?php foreach ($novidades as $p) echo cardProduto($p); ?>
        <?php if (!$novidades): ?><p class="mut">Nenhum equipamento cadastrado ainda.</p><?php endif; ?>
    </div>
</div>

<div class="w sec">
    <h2 style="margin-bottom:18px">Nossas <span class="ac">vantagens</span></h2>
    <div class="g g3">
        <?php foreach ($vantagens as [$t, $d]): ?>
            <div class="card">
                <div class="ac icone-vantagem">■</div>
                <h3><?= e($t) ?></h3>
                <p class="mut"><?= e($d) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="w">
    <h2 style="margin-bottom:18px">Categorias</h2>
    <div class="g g4">
        <?php foreach ($categorias as $c): ?>
            <a href="<?= url('catalogo.php?classe=' . urlencode($c['classe'])) ?>" class="tile-categoria">
                <b><?= e($c['classe']) ?> (<?= (int) $c['total'] ?>)</b>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="w sec" style="text-align:center">
    <h2>Pronto para começar <span class="ac">sua obra?</span></h2>
    <p class="mut" style="margin:10px 0 18px">Peça um orçamento e receba retorno no mesmo dia útil.</p>
    <a class="btn" href="<?= url('contato.php') ?>">Solicitar orçamento</a>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
