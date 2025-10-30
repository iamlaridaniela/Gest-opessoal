<?php
session_start();
require_once __DIR__ . '/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    $stmt = $conn->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['user_nome'] = $usuario['nome'];
            header("Location: dashboard.php");
            exit;
        } else {
            $_SESSION['erro'] = "❌ Senha incorreta.";
            header("Location: login.php");
            exit;
        }
    } else {
        $_SESSION['erro'] = "❌ Usuário não encontrado.";
        header("Location: login.php");
        exit;
    }
}
?>