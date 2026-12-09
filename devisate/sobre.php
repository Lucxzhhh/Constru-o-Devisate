<?php
require __DIR__ . '/funcoes.php';
$titulo = 'Sobre Nós';
$pagina = 'sobre';

$mvv = [
    ['Missão', 'Fornecer ferramentas e materiais de qualidade que tornem a construção mais segura, eficiente e acessível.'],
    ['Visão', 'Ser a maior referência em equipamentos para construção no Brasil, reconhecida pelo atendimento.'],
    ['Valores', 'Qualidade sem concessões, transparência com o cliente e respeito pelo profissional da obra.'],
];
$equipe = [
    ['Nathan Affonso', 'Documentador e Programador'],
    ['Lucas Caldas', 'Designer e Programador'],
];
require __DIR__ . '/topo.php';
?>
<div class="hero" style="padding:70px 0">
    <div class="w">
        <p class="ac">Nossa história</p>
        <h1 style="font-size:clamp(30px,5vw,48px)">Construindo o Brasil<br>há <span class="ac">28 anos</span></h1>
    </div>
</div>

<div class="w sec">
    <div class="g g3">
        <?php foreach ($mvv as [$t, $d]): ?>
            <div class="card"><h3 class="ac"><?= e($t) ?></h3><p class="mut"><?= e($d) ?></p></div>
        <?php endforeach; ?>
    </div>
</div>

<div class="w">
    <div class="g g2 split" style="align-items:center;gap:40px">
        <div>
            <h2>Uma loja de bairro que virou referência nacional</h2>
            <p class="mut" style="margin:14px 0">Fundada em 1998, a Devisate Construções cresceu ouvindo quem está na obra: pedreiros, mestres, engenheiros e quem reforma a própria casa.</p>
            <div class="stats">
                <div><b>94k+</b>clientes</div><div><b>125k+</b>produtos</div><div><b>27</b>estados</div>
            </div>
        </div>
        <div class="ph" style="min-height:240px"></div>
    </div>
</div>

<div class="w sec">
    <h2 style="text-align:center;margin-bottom:22px">Quem está por trás da <span class="ac">Devisate Construções</span></h2>
    <div class="g g2" style="max-width:640px;margin:0 auto">
        <?php foreach ($equipe as [$nome, $cargo]): ?>
            <div class="card">
                <h3><?= e($nome) ?></h3>
                <p class="ac"><?= e($cargo) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="w">
    <div class="band">
        <div><h2>Pronto para começar sua obra?</h2><p>Explore nosso catálogo completo ou fale com a equipe.</p></div>
        <div>
            <a class="btn k" href="<?= url('catalogo.php') ?>">Ver catálogo</a>
            <a class="btn k" href="<?= url('contato.php') ?>">Falar conosco</a>
        </div>
    </div>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
