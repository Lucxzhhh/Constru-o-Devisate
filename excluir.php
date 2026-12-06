<?php
require 'conexao.php';

  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      header('Location: listar.php');
      exit;
  }

$sql = "DELETE FROM equipamento WHERE id_equipamento = :id";
$stmt = $pdo -> prepare($sql);
$stmt -> execute([
    ':id' => $_POST['id'],
]);
header('Location: listar.php');
?>