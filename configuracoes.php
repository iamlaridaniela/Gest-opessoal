<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit();
}

$msg = "";
$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $novoNome = trim($_POST["novo_nome"]);

  if ($novoNome === "") {
    $erro = "❌ O nome não pode estar vazio.";
  } else {
    $stmt = $conn->prepare("UPDATE usuarios SET nome = ? WHERE id = ?");
    $stmt->bind_param("si", $novoNome, $_SESSION["user_id"]);

    if ($stmt->execute()) {
      $_SESSION["user_nome"] = $novoNome;
      $msg = "✅ Nome atualizado com sucesso!";
    } else {
      $erro = "❌ Erro ao atualizar nome.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações - Gestão Pessoal</title>
    <style>
    body {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(rgba(58, 2, 2, 0.9), rgba(58, 2, 2, 0.9)),
            url("img/fundo.png") no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        padding: 0;
        color: #3a0202;
    }

    .config-box {
        background-color: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.25);
        max-width: 420px;
        margin: 60px auto;
        text-align: center;
    }

    .config-box h2 {
        font-size: 28px;
        margin-bottom: 20px;
    }

    .config-box label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        text-align: left;
    }

    .config-box input {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 16px;
    }

    .config-box button {
        background-color: #3a0202;
        color: #fff;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: transform 0.2s ease, background-color 0.3s ease;
    }

    .config-box button:hover {
        background-color: #5c0a0a;
        transform: scale(1.05);
    }

    .config-box p.msg {
        font-weight: bold;
        color: green;
        margin-top: 10px;
    }

    .config-box p.erro {
        font-weight: bold;
        color: red;
        margin-top: 10px;
    }

    .config-box a {
        display: inline-block;
        margin-top: 20px;
        color: #3a0202;
        font-weight: bold;
        text-decoration: none;
    }

    .config-box a:hover {
        text-decoration: underline;
    }
    </style>
</head>

<body>
    <main class="config-box">
        <h2>⚙️ Configurações da Conta</h2>

        <?php if ($msg): ?><p class="msg"><?= $msg ?></p><?php endif; ?>
        <?php if ($erro): ?><p class="erro"><?= $erro ?></p><?php endif; ?>

        <form method="POST">
            <label for="novo_nome">📝 Nome de exibição:</label>
            <input type="text" name="novo_nome" id="novo_nome" value="<?= htmlspecialchars($_SESSION["user_nome"]) ?>"
                required>
            <button type="submit">Salvar alterações</button>
        </form>

        <a href="dashboard.php">⬅ Voltar ao dashboard</a>
    </main>
</body>

</html>