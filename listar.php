<?php
session_start();
require_once "db.php";

// Verifica se o usuário está logado
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION["user_id"];

// Consulta segura usando prepared statement
$stmt = $conn->prepare("SELECT id, titulo, status FROM tarefas WHERE usuario_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$res = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Minhas Tarefas</title>
    <style>
    body {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(rgba(58, 2, 2, 0.9), rgba(58, 2, 2, 0.9)),
            url("img/fundo.png") no-repeat center center fixed;
        background-size: cover;
        color: #3a0202;
        margin: 0;
        padding: 40px;
    }

    h2 {
        text-align: center;
        color: #fff;
        margin-bottom: 20px;
    }

    a {
        color: #fff;
        font-weight: bold;
        text-decoration: none;
        margin-bottom: 20px;
        display: inline-block;
    }

    a:hover {
        text-decoration: underline;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: rgba(255, 255, 255, 0.95);
        box-shadow: 0 0 10px rgba(58, 2, 2, 0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    th,
    td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #3a0202;
        color: #fff;
    }

    select {
        font-size: 14px;
        padding: 6px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }

    td a {
        color: #3a0202;
        font-weight: bold;
        text-decoration: none;
    }

    td a:hover {
        text-decoration: underline;
    }

    p {
        text-align: center;
        margin-top: 30px;
    }
    </style>
</head>

<body>
    <h2>📋 Minhas Tarefas</h2>
    <a href="dashboard.php">⬅ Voltar ao Dashboard</a><br><br>

    <table>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
        <?php while($tarefa = $res->fetch_assoc()): ?>
        <tr>
            <td><?= $tarefa["id"] ?></td>
            <td><?= htmlspecialchars($tarefa["titulo"]) ?></td>
            <td>
                <form action="mudar_status.php" method="get">
                    <input type="hidden" name="id" value="<?= $tarefa["id"] ?>">
                    <select name="status" onchange="this.form.submit()">
                        <option value="Pendente" <?= $tarefa["status"] === "Pendente" ? "selected" : "" ?>>Pendente
                        </option>
                        <option value="Em andamento" <?= $tarefa["status"] === "Em andamento" ? "selected" : "" ?>>Em
                            andamento</option>
                        <option value="Concluída" <?= $tarefa["status"] === "Concluída" ? "selected" : "" ?>>Concluída
                        </option>
                    </select>
                </form>
            </td>
            <td>
                <a href="editar_tarefa.php?id=<?= $tarefa["id"] ?>">✏️ Editar</a> |
                <a href="excluir_tarefa.php?id=<?= $tarefa["id"] ?>" onclick="return confirm('Excluir tarefa?')">🗑️
                    Excluir</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>