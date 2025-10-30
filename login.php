<?php
session_start();
require_once "db.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"]);
  $senha = trim($_POST["senha"]);

  $stmt = $conn->prepare("SELECT id, nome, senha, foto_perfil FROM usuarios WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $res = $stmt->get_result();

  if ($res->num_rows === 1) {
    $user = $res->fetch_assoc();
    if (password_verify($senha, $user["senha"])) {
      $_SESSION["user_id"] = $user["id"];
      $_SESSION["user_nome"] = $user["nome"];
      $_SESSION["user_foto"] = $user["foto_perfil"];

      header("Location: dashboard.php");
      exit();
    } else {
      $erro = "❌ Senha incorreta!";
    }
  } else {
    $erro = "❌ Usuário não encontrado!";
  }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gestão Pessoal</title>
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

    .topo {
        background-color: #fff;
        padding: 20px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .topo .logo img {
        height: 60px;
    }

    .topo h1 {
        margin: 10px 0 0;
        font-size: 28px;
        color: #3a0202;
    }

    .conteudo {
        max-width: 400px;
        margin: 60px auto;
        background-color: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        text-align: center;
    }

    .conteudo h2 {
        margin-bottom: 20px;
        color: #3a0202;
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

    .conteudo p {
        margin-top: 20px;
        font-size: 14px;
    }

    .conteudo a {
        color: #3a0202;
        font-weight: bold;
        text-decoration: none;
    }

    .conteudo a:hover {
        text-decoration: underline;
    }

    .erro {
        color: red;
        font-weight: bold;
        margin-bottom: 15px;
    }
    </style>
</head>

<body>
    <header class="topo">
        <div class="logo">
            <img src="img/logo.png" alt="Logo Gestão Pessoal">
            <h1>Gestão Pessoal</h1>
        </div>
    </header>

    <main class="conteudo">
        <h2>Login</h2>
        <?php if ($erro): ?><p class="erro"><?= $erro ?></p><?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit">Entrar</button>
        </form>

        <p>Não tem conta? <a href="cadastrar.php">Cadastrar</a></p>
    </main>
</body>

</html>