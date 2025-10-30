<?php
require_once 'db.php';
require_once 'verificar_login.php';

$user_id = $_SESSION['user_id'];

// Atualizar perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_nome = trim($_POST['nome']);
    $nova_senha = trim($_POST['senha']);

    if ($novo_nome !== '') {
        $stmt = $conn->prepare("UPDATE usuarios SET nome = ? WHERE id = ?");
        $stmt->bind_param("si", $novo_nome, $user_id);
        $stmt->execute();
    }

    if ($nova_senha !== '') {
        $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
        $stmt->bind_param("si", $senha_hash, $user_id);
        $stmt->execute();
    }

    header("Location: perfil.php");
    exit();
}

// Buscar dados do usuário
$stmt = $conn->prepare("SELECT nome, email FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Meu Perfil</title>
    <style>
    body {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(rgba(58, 2, 2, 0.9), rgba(58, 2, 2, 0.9)),
            url("img/fundo.png") no-repeat center center fixed;
        background-size: cover;
        color: #3a0202;
        margin: 0;
        padding: 0;
    }

    header {
        text-align: center;
        padding: 20px;
        background-color: #3a0202;
        color: #fff;
    }

    header h1 {
        margin-bottom: 10px;
    }

    header a {
        margin: 0 10px;
        color: #fff;
        text-decoration: none;
        font-weight: bold;
        background-color: #5c0a0a;
        padding: 8px 16px;
        border-radius: 6px;
        transition: background-color 0.3s ease;
    }

    header a:hover {
        background-color: #7a1a1a;
    }

    main {
        max-width: 500px;
        margin: 60px auto;
        background-color: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
    }

    h2 {
        margin-bottom: 20px;
        color: #3a0202;
        text-align: center;
    }

    p {
        font-size: 16px;
        margin-bottom: 10px;
    }

    form label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
        text-align: left;
    }

    form input {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 16px;
    }

    form button {
        width: 100%;
        padding: 12px;
        background-color: #3a0202;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    form button:hover {
        background-color: #5c0a0a;
    }
    </style>
</head>

<body>
    <header>
        <h1>👤 Perfil Pessoal</h1>
        <a href="dashboard.php">⬅ Voltar</a>
        <a href="logout.php">🚪 Sair</a>
    </header>

    <main>
        <h2>Informações do Usuário</h2>
        <p><strong>Nome:</strong> <?= htmlspecialchars($usuario['nome']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></p>

        <h2>Editar Perfil</h2>
        <form method="POST">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>">

            <label>Nova Senha:</label>
            <input type="password" name="senha" placeholder="Deixe em branco para manter">

            <button type="submit">Atualizar Perfil</button>
        </form>
    </main>
</body>

</html>