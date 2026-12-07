<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Teste</title>
</head>
<body>
    <h1>Teste JS para PHP</h1>
    <button id="btn">Enviar</button>
    <p id="resultado">Aguardando...</p>

    <script>
        document.getElementById('btn').addEventListener('click', async function () {
            document.getElementById('resultado').textContent = 'Enviando...';

            const dados = new FormData();
            dados.append('id', 7);
            dados.append('preco', 99.90);

            const resposta = await fetch('teste1.php', {
                method: 'POST',
                body: dados
            });

            const texto = await resposta.text();
            document.getElementById('resultado').textContent = texto;
        });
    </script>
</body>
</html>

<?php
require_once "conexao.php";

echo "Conexão com o banco realizada com sucesso!";
?>