<?php
require_once 'verificar_login.php';
require_once 'db.php';

// Dados do usuário logado
$user_nome = $_SESSION['user_nome'] ?? "Usuário";
$user_foto = $_SESSION['user_foto'] ?? "img/perfil1.png"; // imagem personalizada ou padrão
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestão Pessoal</title>
    <style>
    body {
        margin: 0;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(to right, #fff, #fff);
        color: #fff;
        display: flex;
        min-height: 100vh;
    }

    .sidebar {
        width: 250px;
        background-color: #3a0202;
        padding: 20px;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .perfil {
        text-align: center;
    }

    .perfil img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 10px;
    }

    .perfil h3 {
        margin: 0;
        font-size: 18px;
        color: #fff;
    }

    .menu a {
        display: block;
        margin: 15px 0;
        text-decoration: none;
        font-weight: bold;
        color: #fff;
        padding: 10px;
        border-radius: 6px;
        transition: background-color 0.3s ease;
    }

    .menu a:hover,
    .menu a.ativo {
        background-color: #f0e0e0;
    }

    .menu i {
        margin-right: 8px;
    }

    .sair a {
        text-decoration: none;
        color: #fff;
        background-color: #3a0202;
        padding: 10px;
        border-radius: 6px;
        font-weight: bold;
        text-align: center;
        display: block;
        transition: background-color 0.3s ease;
    }

    .sair a:hover {
        background-color: #5c0a0a;
    }

    .conteudo {
        flex: 1;
        padding: 60px;
        background: url("img/fundo.png") no-repeat center center fixed;
        background-size: cover;
        color: black;
    }

    .conteudo h1 {
        font-size: 32px;
        margin-bottom: 20px;
    }

    .conteudo p {
        font-size: 18px;
    }

    @media (max-width: 768px) {
        body {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
            flex-direction: row;
            justify-content: space-around;
            align-items: center;
        }

        .conteudo {
            padding: 30px;
        }
    }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="perfil">
            <img src="<?= htmlspecialchars($user_foto) ?>" alt="Foto de perfil">
            <h3><?= htmlspecialchars($user_nome) ?></h3>
        </div>

        <nav class="menu">
            <a href="dashboard.php" class="ativo"><i>🏠</i> Dashboard</a>
            <a href="tarefas.php"><i>🗂</i> Tarefas</a>
            <a href="perfil.php"><i>👤</i> Perfil</a>
            <a href="configuracoes.php"><i>⚙️</i> Configurações</a>
        </nav>

        <div class="sair">
            <a href="logout.php"><i>🚪</i> Sair</a>
        </div>
    </aside>

    <main class="conteudo">
        <h1>Bem-vinda(o) na sua gestão pessoal, <?= htmlspecialchars($user_nome) ?> 👋</h1>
        <p>Escolha uma opção no menu lateral para começar.</p>
    </main>

</body>

</html>