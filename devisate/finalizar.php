<?php
// Recebe o carrinho + dados do cliente e grava no banco:
//   cliente -> pedido -> produto_cliente (cópia do produto no momento da compra) -> itens_pedido
// e desconta o estoque em "equipamento". Tudo dentro de UMA transação.
require __DIR__ . '/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('carrinho.php');
}
verificarCsrf();

// ---------- 1) Lê e valida o que veio do formulário ----------
$erros   = [];
$cliente = lerCliente($_POST, $erros);

// Itens: [{id, qtd}, ...] — somamos quantidades repetidas
$quantidades = [];
foreach ((array) json_decode($_POST['itens'] ?? '[]', true) as $item) {
    $idItem = (int) ($item['id'] ?? 0);
    $qtd    = (int) ($item['qtd'] ?? 0);
    if ($idItem > 0 && $qtd > 0) {
        $quantidades[$idItem] = ($quantidades[$idItem] ?? 0) + $qtd;
    }
}
if (!$quantidades) $erros[] = 'O carrinho está vazio.';

if ($erros) {
    flash(implode(' ', $erros), 'erro');
    redirecionar('carrinho.php');
}

// ---------- 2) Grava no banco (transação: ou grava tudo, ou nada) ----------
try {
    $pdo->beginTransaction();

    // Busca os produtos NO BANCO (preço e estoque reais) e trava as linhas.
    // Só entram produtos de venda: máquinas de aluguel têm página própria.
    $ids = array_keys($quantidades);
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM equipamento WHERE id_equipamento IN ($in) AND tipo = 'venda' FOR UPDATE");
    $stmt->execute($ids);
    $produtos = [];
    foreach ($stmt as $p) {
        $produtos[(int) $p['id_equipamento']] = $p;
    }

    $total = 0.0;
    foreach ($quantidades as $idItem => $qtd) {
        if (!isset($produtos[$idItem])) {
            throw new RuntimeException('Um dos produtos do carrinho não existe mais.');
        }
        if ((int) $produtos[$idItem]['quantidade'] < $qtd) {
            throw new RuntimeException('Estoque insuficiente para "' . $produtos[$idItem]['nome'] . '".');
        }
        $total += (float) $produtos[$idItem]['valor'] * $qtd;
    }
    $total = round($total, 2);

    $idCliente = salvarCliente($pdo, $cliente);

    // Pedido
    $pdo->prepare('INSERT INTO pedido (id_cliente, valor_total) VALUES (?, ?)')->execute([$idCliente, $total]);
    $idPedido = (int) $pdo->lastInsertId();

    $insProdC = $pdo->prepare('INSERT INTO produto_cliente (nome, foto, quantidade, preco, classe) VALUES (?,?,?,?,?)');
    $insItem  = $pdo->prepare('INSERT INTO itens_pedido (id_pedido, id_produtoc, quantidade, preco_unitario) VALUES (?,?,?,?)');
    $baixa    = $pdo->prepare('UPDATE equipamento SET quantidade = quantidade - ? WHERE id_equipamento = ?');

    foreach ($quantidades as $idItem => $qtd) {
        $p = $produtos[$idItem];
        // produto_cliente guarda uma "foto" do produto como estava na hora da compra
        $insProdC->execute([$p['nome'], $p['imagem'], $qtd, $p['valor'], $p['classe'] ?: 'Sem classe']);
        $insItem->execute([$idPedido, $pdo->lastInsertId(), $qtd, $p['valor']]);
        $baixa->execute([$qtd, $idItem]);
    }

    $pdo->commit();
} catch (RuntimeException $e) {
    $pdo->rollBack();
    flash($e->getMessage(), 'erro');
    redirecionar('carrinho.php');
} catch (PDOException $e) {
    $pdo->rollBack();
    flash('Não foi possível registrar o pedido. Tente novamente.', 'erro');
    redirecionar('carrinho.php');
}

$_SESSION['ultimo_pedido'] = $idPedido;   // só quem fez o pedido pode ver a confirmação
redirecionar("pedido_ok.php?id=$idPedido");
