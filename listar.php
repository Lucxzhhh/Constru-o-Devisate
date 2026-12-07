
<?php
require 'conexao.php';

$stmt = $pdo->query("SELECT * FROM equipamento");
$lista = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorar</title>

    <style>
        body { font-family: sans-serif; padding: 20px; }

        .card-explorar {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 12px;
            width: 180px;
        }

        .card img {
            width: 150px;
            height: 150px;
            object-fit: cover;
        }

        .hiddenButtonBuy {
            display: none;
        }
        
        #cart {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="card-explorar">
        <?php foreach ($lista as $linha): ?>

            <div class="card" data-id="<?= $linha['id_equipamento'] ?>">
                <h3><?= htmlspecialchars($linha['nome']) ?></h3>
                <p class="price">R$ <?= htmlspecialchars($linha['valor']) ?></p>
                <h2><?= htmlspecialchars($linha['marca']) ?></h2>
                <p><?= htmlspecialchars($linha['quantidade']) ?></p>
                <p><?= htmlspecialchars($linha['descricao']) ?></p>
                <p><?= htmlspecialchars($linha['classe']) ?></p>
                <img src="<?= htmlspecialchars($linha['imagem'] ?? '') ?>" alt="">
                <button class="addCart">Carrinho</button>
                <a href="editar.php?id=<?= $linha['id_equipamento'] ?>">Editar</a>
                <a href="confirmar_exclusao.php?id=<?= $linha['id_equipamento'] ?>">Excluir</a>
            </div>
        <?php endforeach ?>

    </div>
    <button id="buy">
        Abrir carrinho (<span id="contador">0</span>)
    </button>
    <div id="cart" class="hiddenButtonBuy">
        <button id="close">Fechar</button>
        <h2>Meu carrinho</h2>
        <div id="items"></div>
        <p id="total">Total: R$ 0,00</p>
    </div>

    <script src="men.js"></script>
</body>
</html>
