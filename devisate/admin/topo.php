<?php
// Topo do painel. Antes de incluir, chame exigirLogin() e defina $titulo e $pagina.
function itemAdmin(string $arq, string $texto, string $chave, string $atual): string
{
    return '<a href="' . url("admin/$arq") . '" class="' . ($chave === $atual ? 'on' : '') . '">' . $texto . '</a>';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | Devisate Construções</title>
    <link rel="stylesheet" href="<?= url('estilo.css') ?>">
</head>
<body>
<div class="admin">
    <aside class="side">
        <div class="logo">DEVISATE CONSTRUÇÕES</div>
        <nav>
            <?= itemAdmin('index.php', '📊 Dashboard', 'dashboard', $pagina) ?>
            <?= itemAdmin('equipamentos.php', '🛠 Equipamentos', 'equipamentos', $pagina) ?>
            <?= itemAdmin('alugueis.php', '📅 Aluguéis', 'alugueis', $pagina) ?>
            <?= itemAdmin('pedidos.php', '🧾 Pedidos', 'pedidos', $pagina) ?>
            <?= itemAdmin('clientes.php', '👤 Clientes', 'clientes', $pagina) ?>
            <a href="<?= url('index.php') ?>">🌐 Ver o site</a>
            <a href="<?= url('logout.php') ?>">⎋ Sair</a>
        </nav>
        <p class="mut pequeno">Logado como<br><b><?= e($_SESSION['nome_usuario'] ?? '') ?></b></p>
    </aside>
    <section class="conteudo">
        <?php mostrarFlash(); ?>
