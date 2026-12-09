<?php
require __DIR__ . '/funcoes.php';

// Filtros vindos da URL: catalogo.php?tipo=aluguel&q=gerador&classe=Máquinas
$tipo   = $_GET['tipo'] ?? '';                       // venda, aluguel ou vazio (tudo)
$busca  = trim($_GET['q'] ?? '');
$classe = trim($_GET['classe'] ?? '');
if (!in_array($tipo, ['venda', 'aluguel'], true)) {
    $tipo = '';
}

$titulo = $tipo === 'aluguel' ? 'Alugar máquinas' : 'Catálogo';
$pagina = $tipo === 'aluguel' ? 'aluguel' : 'catalogo';

$sql = 'SELECT * FROM equipamento WHERE 1=1';
$params = [];
if ($tipo !== '') {
    $sql .= ' AND tipo = ?';
    $params[] = $tipo;
}
if ($busca !== '') {
    $sql .= ' AND (nome LIKE ? OR marca LIKE ? OR descricao LIKE ?)';
    array_push($params, "%$busca%", "%$busca%", "%$busca%");
}
if ($classe !== '') {
    $sql .= ' AND classe = ?';
    $params[] = $classe;
}
$sql .= ' ORDER BY nome';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produtos = $stmt->fetchAll();

$classes = $pdo->query("SELECT DISTINCT classe FROM equipamento WHERE classe <> '' ORDER BY classe")->fetchAll(PDO::FETCH_COLUMN);

// Abas "Tudo / Comprar / Alugar"
$abas = ['' => 'Tudo', 'venda' => 'Comprar', 'aluguel' => 'Alugar'];

require __DIR__ . '/topo.php';
?>
<div class="w sec" style="padding-top:30px">
    <div class="card cabecalho-catalogo">
        <div>
            <?php if ($tipo === 'aluguel'): ?>
                <h2>Aluguel de <span class="ac">máquinas</span></h2>
                <p class="mut" style="margin-top:6px">Pague por dia de uso. Retire na loja e devolva no último dia.</p>
            <?php else: ?>
                <h2>Ferramentas &amp; <span class="ac">Materiais</span></h2>
            <?php endif; ?>
        </div>
        <div class="stats">
            <div><b><?= count($produtos) ?></b>itens</div>
            <div><b><?= count($classes) ?></b>categorias</div>
        </div>
    </div>

    <div class="abas">
        <?php foreach ($abas as $valor => $nome): ?>
            <a href="<?= url('catalogo.php' . ($valor !== '' ? "?tipo=$valor" : '')) ?>" class="<?= $valor === $tipo ? 'on' : '' ?>"><?= $nome ?></a>
        <?php endforeach; ?>
    </div>

    <form class="barra" method="get">
        <input type="hidden" name="tipo" value="<?= e($tipo) ?>">
        <input type="search" name="q" value="<?= e($busca) ?>" placeholder="Buscar equipamento...">
        <select name="classe" onchange="this.form.submit()">
            <option value="">Todas as categorias</option>
            <?php foreach ($classes as $c): ?>
                <option value="<?= e($c) ?>" <?= $c === $classe ? 'selected' : '' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn s">Buscar</button>
        <?php if ($busca !== '' || $classe !== ''): ?>
            <a class="btn o s" href="<?= url('catalogo.php' . ($tipo !== '' ? "?tipo=$tipo" : '')) ?>">Limpar</a>
        <?php endif; ?>
    </form>

    <div class="g g4">
        <?php foreach ($produtos as $p) echo cardProduto($p); ?>
    </div>
    <?php if (!$produtos): ?>
        <p class="mut" style="margin-top:20px">Nenhum equipamento encontrado.</p>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
