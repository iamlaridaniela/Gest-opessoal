<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit();
}

$id = intval($_GET["id"]);
$msg = "";

$stmt = $conn->prepare("SELECT * FROM tarefas WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $id, $_SESSION["user_id"]);
$stmt->execute();
$res = $stmt->get_result();
$tarefa = $res->fetch_assoc();

if (!$tarefa) {
  die("Tarefa não encontrada.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $titulo = trim($_POST["titulo"]);
  $descricao = trim($_POST["descricao"]);

  $stmt = $conn->prepare("UPDATE tarefas SET titulo = ?, descricao = ? WHERE id = ?");
  $stmt->bind_param("ssi", $titulo, $descricao, $id);

  if ($stmt->execute()) {
    header("Location: tarefas.php");

    exit();
  } else {
    $msg = "❌ Erro ao atualizar.";
  }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Editar Tarefa</title>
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

    .container {
        max-width: 500px;
        margin: 80px auto;
        background-color: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        text-align: center;
    }

    h2 {
        margin-bottom: 20px;
        color: #3a0202;
    }

    form input,
    form textarea {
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

    .msg {
        font-weight: bold;
        margin-bottom: 15px;
        color: red;
    }

    a {
        display: inline-block;
        margin-top: 20px;
        color: #3a0202;
        font-weight: bold;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>✏️ Editar Tarefa</h2>
        <?php if ($msg): ?><p class="msg"><?= $msg ?></p><?php endif; ?>

        <form method="POST">
            <input type="text" name="titulo" value="<?= htmlspecialchars($tarefa['titulo']) ?>" required>
            <textarea name="descricao" rows="4"><?= htmlspecialchars($tarefa['descricao']) ?></textarea>
            <button type="submit">Salvar Alterações</button>
        </form>

        <a href="dashboard.php">⬅ Voltar ao Dashboard</a>
    </div>
</body>

</html>