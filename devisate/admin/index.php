<?php
require __DIR__ . '/../funcoes.php';
exigirLogin();

$titulo = 'Dashboard';
$pagina = 'dashboard';

// Números dos cards (uma consulta para cada indicador)
$resumo = [
    'equipamentos' => (int) $pdo->query('SELECT COUNT(*) FROM equipamento')->fetchColumn(),
    'estoque'      => (int) $pdo->query("SELECT COALESCE(SUM(quantidade),0) FROM equipamento WHERE tipo = 'venda'")->fetchColumn(),
    'valor_estoque'=> (float) $pdo->query("SELECT COALESCE(SUM(quantidade*valor),0) FROM equipamento WHERE tipo = 'venda'")->fetchColumn(),
    'clientes'     => (int) $pdo->query('SELECT COUNT(*) FROM cliente')->fetchColumn(),
    'pedidos'      => (int) $pdo->query('SELECT COUNT(*) FROM pedido')->fetchColumn(),
    'faturamento'  => (float) $pdo->query('SELECT COALESCE(SUM(valor_total),0) FROM pedido')->fetchColumn(),
    'alugueis_abertos' => (int) $pdo->query("SELECT COUNT(*) FROM aluguel WHERE status IN ('reservado','em_uso')")->fetchColumn(),
    'receita_alugueis' => (float) $pdo->query("SELECT COALESCE(SUM(valor_total),0) FROM aluguel WHERE status <> 'cancelado'")->fetchColumn(),
];

// Faturamento dos últimos 6 meses (para o gráfico)
$vendas = $pdo->query(
    "SELECT DATE_FORMAT(data_pedido, '%m/%Y') AS mes, SUM(valor_total) AS total
       FROM pedido
      WHERE data_pedido >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 5 MONTH)
      GROUP BY YEAR(data_pedido), MONTH(data_pedido), mes
      ORDER BY YEAR(data_pedido), MONTH(data_pedido)"
)->fetchAll();

$baixoEstoque = $pdo->query("SELECT id_equipamento, nome, quantidade FROM equipamento WHERE tipo = 'venda' AND quantidade <= 5 ORDER BY quantidade, nome LIMIT 8")->fetchAll();
// Aluguéis que ainda não foram devolvidos (os que vencem primeiro aparecem antes)
$emAberto = $pdo->query(
    "SELECT a.id_aluguel, a.data_inicio, a.data_fim, a.quantidade, a.status, c.nome AS cliente, e.nome AS equipamento
       FROM aluguel a JOIN cliente c USING (id_cliente) JOIN equipamento e USING (id_equipamento)
      WHERE a.status IN ('reservado','em_uso') ORDER BY a.data_fim LIMIT 6"
)->fetchAll();
$hoje = date('Y-m-d');
$recentes = $pdo->query(
    'SELECT p.id_pedido, p.data_pedido, p.valor_total, c.nome FROM pedido p JOIN cliente c USING (id_cliente) ORDER BY p.data_pedido DESC LIMIT 6'
)->fetchAll();

require __DIR__ . '/topo.php';
?>
<h2 class="titulo-pagina">Dashboard</h2>

<div class="cards-resumo">
    <div class="card"><span class="mut pequeno">Equipamentos</span><b><?= $resumo['equipamentos'] ?></b></div>
    <div class="card"><span class="mut pequeno">Unidades à venda</span><b><?= $resumo['estoque'] ?></b></div>
    <div class="card"><span class="mut pequeno">Valor do estoque</span><b><?= dinheiro($resumo['valor_estoque']) ?></b></div>
    <div class="card"><span class="mut pequeno">Clientes</span><b><?= $resumo['clientes'] ?></b></div>
    <div class="card"><span class="mut pequeno">Pedidos</span><b><?= $resumo['pedidos'] ?></b></div>
    <div class="card"><span class="mut pequeno">Faturamento (vendas)</span><b><?= dinheiro($resumo['faturamento']) ?></b></div>
    <div class="card"><span class="mut pequeno">Aluguéis em aberto</span><b><?= $resumo['alugueis_abertos'] ?></b></div>
    <div class="card"><span class="mut pequeno">Total em aluguéis</span><b><?= dinheiro($resumo['receita_alugueis']) ?></b></div>
</div>

<div class="g g2">
    <div class="card">
        <h3>Faturamento (últimos 6 meses)</h3>
        <?php if ($vendas): ?>
            <canvas id="grafico" class="grafico"></canvas>
        <?php else: ?>
            <p class="mut" style="margin-top:10px">Ainda não há pedidos no período.</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3>Estoque baixo (até 5 un.)</h3>
        <table class="tabela">
            <?php foreach ($baixoEstoque as $e): ?>
                <tr>
                    <td><a href="<?= url('admin/equipamento_form.php?id=' . $e['id_equipamento']) ?>"><?= e($e['nome']) ?></a></td>
                    <td><span class="badge <?= $e['quantidade'] <= 0 ? 'zerado' : 'baixo' ?>"><?= (int) $e['quantidade'] ?> un.</span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$baixoEstoque): ?><tr><td class="mut">Tudo certo com o estoque. 👍</td></tr><?php endif; ?>
        </table>
    </div>

    <div class="card" style="grid-column:1/-1">
        <div class="row" style="justify-content:space-between">
            <h3>Aluguéis em aberto</h3>
            <a class="ac pequeno" href="<?= url('admin/alugueis.php') ?>">Ver todos</a>
        </div>
        <div class="tabela-wrap"><table class="tabela">
            <tr><th>Equipamento</th><th>Cliente</th><th>Retirada</th><th>Devolução</th><th>Situação</th></tr>
            <?php foreach ($emAberto as $a): ?>
                <?php $atrasado = $a['status'] === 'em_uso' && $a['data_fim'] < $hoje; ?>
                <tr>
                    <td><?= e($a['equipamento']) ?> × <?= (int) $a['quantidade'] ?></td>
                    <td><?= e($a['cliente']) ?></td>
                    <td><?= date('d/m/Y', strtotime($a['data_inicio'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($a['data_fim'])) ?></td>
                    <td><span class="badge <?= $atrasado ? 'atrasado' : e($a['status']) ?>"><?= $atrasado ? 'Atrasado' : e(statusAluguel()[$a['status']]) ?></span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$emAberto): ?><tr><td colspan="5" class="mut">Nenhum aluguel em aberto.</td></tr><?php endif; ?>
        </table></div>
    </div>

    <div class="card" style="grid-column:1/-1">
        <h3>Pedidos recentes</h3>
        <div class="tabela-wrap"><table class="tabela">
            <tr><th>Pedido</th><th>Cliente</th><th>Data</th><th>Total</th></tr>
            <?php foreach ($recentes as $r): ?>
                <tr>
                    <td><a class="ac" href="<?= url('admin/pedido.php?id=' . $r['id_pedido']) ?>">#<?= $r['id_pedido'] ?></a></td>
                    <td><?= e($r['nome']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($r['data_pedido'])) ?></td>
                    <td><?= dinheiro($r['valor_total']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table></div>
    </div>
</div>

<?php if ($vendas): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Dados vindos do MySQL (preparados pelo PHP lá em cima)
    const dados = <?= json_encode($vendas, JSON_UNESCAPED_UNICODE) ?>;
    new Chart(document.getElementById("grafico"), {
        type: "bar",
        data: {
            labels: dados.map((d) => d.mes),
            datasets: [{ label: "Faturamento (R$)", data: dados.map((d) => Number(d.total)), backgroundColor: "#f5a623" }],
        },
        options: { plugins: { legend: { display: false } }, scales: { x: { ticks: { color: "#8b8d93" } }, y: { ticks: { color: "#8b8d93" } } } },
    });
</script>
<?php endif; ?>
<?php require __DIR__ . '/rodape.php'; ?>
