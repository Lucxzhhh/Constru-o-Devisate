<?php
include 'conexao.php';
    $stmt = $pdo->query("SELECT COUNT(*)  FROM equipamento");
    $lista = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->query("SELECT SUM(quantidade) FROM equipamento");
    $totalUnidade = $stmt->fetchColumn();
   
    $stmt = $pdo->query("SELECT SUM(valor * quantidade) FROM equipamento");
    $valorEstoque = $stmt->fetchColumn();
    echo '$stmt';
    echo '$pdo';
?>