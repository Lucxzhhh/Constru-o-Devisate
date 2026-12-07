
<?php

require_once __DIR__ . '/conexao.php';

header('Content-Type: application/json; charset=utf-8');

$id = $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(["erro" => "ID não recebido"]);
    exit;
}

$sql = "SELECT * FROM equipamento WHERE id_equipamento = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    echo json_encode(["erro" => "Produto não encontrado"]);
    exit;
}

echo json_encode($produto);

?>
