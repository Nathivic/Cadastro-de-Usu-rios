<?php
session_start();

if (!$_SESSION['logado']) {
    header("Location: public/formLogin.php");
    exit;
}

require "../app/functions.php";

$dataFile = "../app/users.json";
$usuario = loadJson($dataFile);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de $usuarios</title>
</head>
<body>
    <a href="../index.php">Início</a><br>
    <a href="formUsuario.php">Cadastrar Usuario</a>

    <h1>Listagem de Usuarios Cadastrados</h1>

    <table border="1">
        <thead>
            <tr>
                <th>Nome</th>
                <th>senha</th>
            </tr>
        </thead>

        <tbody>
        <?php
            foreach($usuario as $usuario):
               ?>
                <tr>
                    <td><?= $usuario['nome'] ?></td>
                    <td><?= $usuario['senha'] ?></td>
                </tr>   
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>