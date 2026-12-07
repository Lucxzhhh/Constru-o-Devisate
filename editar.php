<?php
require 'conexao.php';

$stmt = $pdo ->prepare("SELECT * FROM equipamento WHERE id_equipamento = :id_equipamento");
$stmt->execute([':id_equipamento' => $_GET['id']]);
$equipamento = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
</head>
<body>
    <form action="atualizar.php" method="POST">
         <label for="nome">Nome : </label>
        <input type="text"  name="nome" value="<?php echo $equipamento['nome']; ?>">
        
        <label for="marca">marca : </label>
        <input type="text" name="marca" value="<?php echo $equipamento['marca']; ?>">

        <label for="quantidade">quantidade : </label>
        <input type="text" name="quantidade" value="<?php echo $equipamento['quantidade']; ?>">

        <label for="valor">valor : </label>
        <input type="number" id="valor" name="valor" step="0.01" value="<?php echo $equipamento['valor']; ?>">

        <label for="descricao">descricao : </label>
        <input type="text" name="descricao" value="<?php echo $equipamento['descricao']; ?>">

        <label for="descricao">Classe : </label>
        <input type="text" name="classe" value="<?php echo $equipamento['classe']; ?>">
        
           <input type="hidden" name="id" value="<?php echo $equipamento['id_equipamento']; ?>">
    <button type="submit">Salvar</button>
    </form>
</body>
</html>