<?php
require __DIR__ . '/funcoes.php';
$titulo = 'Blog';
$pagina = 'blog';

$posts = [
    ['Guia completo de EPIs para obra residencial', 'Segurança'],
    ['Serra circular vs. serra tico-tico: qual usar', 'Ferramentas'],
    ['Organização de ferramentas: 7 soluções para sua oficina', 'Organização'],
    ['Manutenção preventiva de ferramentas elétricas', 'Manutenção'],
    ['Chaves e alicates: como identificar cada um', 'Ferramentas'],
];
require __DIR__ . '/topo.php';
?>
<div class="w sec" style="padding-top:34px">
    <p class="ac pequeno">Conhecimento técnico</p>
    <h1 style="font-size:clamp(30px,5vw,44px)">Blog <span class="ac">Devisate Construções</span></h1>

    <div class="card" style="padding:28px;margin:20px 0 14px">
        <span class="cat">Ferramentas</span>
        <h2 style="margin:8px 0;font-size:26px">Como escolher a furadeira certa para cada tipo de obra</h2>
        <p class="mut">Entenda as diferenças entre potência, impacto e velocidade antes de comprar.</p>
    </div>

    <div class="g g3">
        <?php foreach ($posts as [$t, $c]): ?>
            <div class="card">
                <span class="cat"><?= e($c) ?></span>
                <h3 style="margin-top:6px"><?= e($t) ?></h3>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
