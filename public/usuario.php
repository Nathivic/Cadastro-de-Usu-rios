<?php
session_start();

require "../app/functions.php";

$usersFile = "../app/users.json";
$usuario = loadJson($usersFile);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nome = htmlspecialchars(trim($_POST['nome'])) ?? '';
    $senha = htmlspecialchars(trim($_POST['senha'])) ?? '';

    if (!isset($nome) || !isset($senha) || empty($nome)  || empty($senha)) {
        $_SESSION['erro'] = "Preencha todos os campos";
        header("Location:formUsuario.php");
        exit;
    }

    $novo = [
        "username" => $nome,
        "password" => password_hash($senha, PASSWORD_DEFAULT)
    ];

    $usuario[] = $novo;
    saveJson($usersFile, $usuario);
    header("Location:formLogin.php");
    exit;
}