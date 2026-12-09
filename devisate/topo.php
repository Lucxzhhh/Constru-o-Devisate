<?php
// Topo do site. Antes de incluir, defina $titulo e $pagina.
$titulo = $titulo ?? 'Início';
$pagina = $pagina ?? '';

function itemMenu(string $arq, string $texto, string $chave, string $atual): string
{
    return '<a href="' . url($arq) . '" class="' . ($chave === $atual ? 'on' : '') . '">' . $texto . '</a>';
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
<body<?= !empty($limparCarrinho) ? ' data-limpar-carrinho="1"' : '' ?>>
<header>
    <div class="w">
        <a class="logo" href="<?= url('index.php') ?>">DEVISATE CONSTRUÇÕES</a>
        <nav>
            <?= itemMenu('catalogo.php?tipo=venda', 'Comprar', 'catalogo', $pagina) ?>
            <?= itemMenu('catalogo.php?tipo=aluguel', 'Alugar', 'aluguel', $pagina) ?>
            <?= itemMenu('sobre.php', 'Sobre Nós', 'sobre', $pagina) ?>
            <?= itemMenu('blog.php', 'Blog', 'blog', $pagina) ?>
            <?= itemMenu('contato.php', 'Contato', 'contato', $pagina) ?>
            <?= estaLogado() ? itemMenu('admin/index.php', 'Painel', 'admin', $pagina) : '' ?>
        </nav>
        <a class="btn s" href="<?= url('carrinho.php') ?>">🛒 Carrinho (<span class="cart-count">0</span>)</a>
    </div>
</header>
<main>
<?php mostrarFlash(); ?>
