<?php
require 'conexao.php';

$stmt = $pdo ->prepare("SELECT * FROM equipamento WHERE id_equipamento = :id_equipamento");
$stmt->execute([':id_equipamento' => $_GET['id']]);
$equipamento = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Deseja excluir este produto</h2>
    <h3>Nome :<?php echo $equipamento['nome']; ?></h3>
    <h3>Marca :<?php echo $equipamento['marca']; ?></h3>
     <h3>Valor :<?php echo $equipamento['valor']; ?></h3>
     <h3>Classe :<?php echo $equipamento['classe']; ?></h3>
     <form action="excluir.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $equipamento['id_equipamento']; ?>">
        <button type="submit">Excluir</button>
        <a href="listar.php">Cancelar</a>
     </form>
</body>
</html>