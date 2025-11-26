<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuários</title>
    
</head>
<body>


    <h1>Cadastro de Usuários</h1>

    <form action="usuario.php" method="post" onsubmit="return validar()">
        <input type="text" name="nome" placeholder="Nome do Usuário"><br><br>
        <input type="text" name="senha" placeholder="Senha"><br><br>
        <input type="submit" value="Cadastrar">
    </form>
    <script src="js/validacao.js"></script>
</body>
</html>