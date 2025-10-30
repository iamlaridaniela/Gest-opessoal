<?php
require "db.php";

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Salvar Usuário</title>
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

    .resultado-box {
        background-color: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 12px;
        max-width: 500px;
        margin: 80px auto;
        text-align: center;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.25);
    }

    .resultado-box p.msg {
        color: green;
        font-weight: bold;
        font-size: 18px;
        margin-bottom: 20px;
    }

    .resultado-box p.erro {
        color: red;
        font-weight: bold;
        font-size: 18px;
        margin-bottom: 20px;
    }

    .resultado-box .botoes a {
        display: inline-block;
        margin: 10px;
        padding: 10px 20px;
        background-color: #3a0202;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    .resultado-box .botoes a:hover {
        background-color: #5c0a0a;
    }
    </style>
</head>

<body>
    <div class="resultado-box">
        <?php
    if ($nome === "" || $email === "") {
      echo '<p class="erro">❌ Preencha nome e e-mail.</p>';
    } else {
      $sql = "INSERT INTO usuarios (nome, email) VALUES (?, ?)";
      $stmt = mysqli_prepare($conn, $sql);

      if (!$stmt) {
        echo '<p class="erro">Erro ao preparar: ' . mysqli_error($conn) . '</p>';
      } else {
        mysqli_stmt_bind_param($stmt, "ss", $nome, $email);

        if (mysqli_stmt_execute($stmt)) {
          echo '<p class="msg">✅ Usuário cadastrado com sucesso!</p>';
        } else {
          echo '<p class="erro">Erro ao inserir: ' . mysqli_stmt_error($stmt) . '</p>';
        }

        mysqli_stmt_close($stmt);
      }
      mysqli_close($conn);
    }
    ?>
        <div class="botoes">
            <a href="form.html">⬅ Voltar</a>
            <a href="listar.php">📋 Listar usuários</a>
        </div>
    </div>
</body>

</html>