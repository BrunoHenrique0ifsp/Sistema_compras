<?php
session_start();
include '../sql/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM Usuario WHERE email = '$email' AND senha = '$senha'";
    $result = $conexao->query($sql);

    if ($result->num_rows == 1) {
        $usuario = $result->fetch_assoc();
        $_SESSION['idUsuario'] = $usuario['idUsuario'];
        $_SESSION['nome'] = $usuario['nome'];

        header("Location: ../index.php");
        exit;
    } else {
        echo "Usuário ou senha inválidos!";
    }
}
?>
