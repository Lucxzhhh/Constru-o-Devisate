<?php
/* echo $_POST['nome'];
echo $_POST['marca'];
echo $_POST['quantidade'];
echo $_POST['valor'];
echo $_POST['descricao']; */

require 'conexao.php';


$valores = str_replace(",", ".", $_POST['valor']);
$sql = "INSERT INTO equipamento (nome, marca, quantidade, valor, descricao, classe) VALUES (:nome, :marca, :quantidade, :valor, :descricao, :classe)";
$stmt = $pdo -> prepare ($sql);
$stmt ->execute([
    ':nome' => $_POST['nome'],
    ':marca' => $_POST['marca'],
    ':quantidade' => $_POST['quantidade'],
    ':valor' => $valores,
    ':descricao' => $_POST['descricao'],
    ':classe' =>$_POST['classe']
]);
header('Location: listar.php');
?>