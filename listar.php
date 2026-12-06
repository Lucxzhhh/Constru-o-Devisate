<?php
require 'conexao.php';

$stmt = $pdo->query("SELECT * FROM equipamento");
$lista = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($lista as $linha) {
    echo $linha['nome'], " - ",$linha['marca'], " - ", $linha['quantidade'], " - ",$linha['valor'], " - ",$linha['descricao'], " - ", $linha['classe'] . "<br>" ;
    echo "<a href='editar.php?id=" . $linha['id_equipamento'] . "'>Editar</a>";
    echo "<a href='confirmar_exclusao.php?id=" . $linha['id_equipamento'] . "'>Excluir</a>";
    }
?>