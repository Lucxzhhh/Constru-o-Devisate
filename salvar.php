<?php
/* echo $_POST['nome'];
echo $_POST['marca'];
echo $_POST['quantidade'];
echo $_POST['valor'];
echo $_POST['descricao']; */

require 'conexao.php';

$imagem = $_FILES['imagem'];
$nomeImagem = $imagem['name'];
$temporario = $imagem['tmp_name'];
$destino = 'imagens/' . $nomeImagem;

if(move_uploaded_file($temporario, $destino)){
    echo"IMAGEM SALVA";
}else{
    echo"ERRO COM A IMAGEM";
}

$valor = str_replace(",", ".", $_POST['valor']);
$sql = "INSERT INTO equipamento (nome, quantidade, marca,  valor,  descricao, classe, imagem) VALUES (:nome,:quantidade, :marca, :valor,  :descricao, :classe,  :imagem)";
$stmt = $pdo -> prepare ($sql);
$stmt ->execute([
    ':nome' => $_POST['nome'],
    ':quantidade' => $_POST['quantidade'],
    ':marca' => $_POST['marca'],
    ':valor' => $valor,
    ':descricao' => $_POST['descricao'],
    ':classe' => $_POST['classe'],
    ':imagem' => $destino
]);
header('Location: listar.php');
?>