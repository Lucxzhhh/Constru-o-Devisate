<?php
require 'conexao.php';

$valor = str_replace(",", ".", $_POST['valor']);
$sql = "UPDATE equipamento SET nome = :nome, marca = :marca, quantidade = :quantidade, valor = :valor, descricao = :descricao, classe = :classe WHERE id_equipamento = :id";
$stmt = $pdo -> prepare ($sql);
$stmt -> execute([
    ':nome' => $_POST['nome'],
    ':marca' => $_POST['marca'],
    ':quantidade' => $_POST['quantidade'],
    ':valor' => $valor,
    ':descricao' => $_POST['descricao'],
    ':classe' => $_POST['classe'],
    ':id' => $_POST['id'],
]);
header('Location: listar.php');
?>