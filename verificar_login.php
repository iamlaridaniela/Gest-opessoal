<?php
session_start(); // Inicia a sessão

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    // Redireciona para login se não estiver autenticado
    header("Location: login.php");
    exit;
}
?>