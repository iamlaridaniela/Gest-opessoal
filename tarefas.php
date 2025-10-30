<?php
require_once 'verificar_login.php';
require_once 'db.php';

$user_id = $_SESSION['user_id'];

// Inserir nova tarefa
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['titulo'])) {
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $status = "Pendente";

    $stmt = $conn->prepare("INSERT INTO tarefas (titulo, descricao, status, data_criacao, usuario_id) VALUES (?, ?, ?, NOW(), ?)");
    $stmt->bind_param("sssi", $titulo, $descricao, $status, $user_id);
    $stmt->execute();
}

// Listar tarefas do usuário
$stmt = $conn->prepare("SELECT * FROM tarefas WHERE usuario_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$tarefas = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Minhas Tarefas</title>
    <style>
    body {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(rgba(58, 2, 2, 0.85), rgba(58, 2, 2, 0.85)),
            url("img/fundo.png") no-repeat center center fixed;
        background-size: cover;
        color: #3a0202;
        min-height: 100vh;
        padding: 40px;
    }

    header {
        text-align: center;
        margin-bottom: 30px;
        color: #fff;
    }

    header h1 {
        font-size: 32px;
        margin-bottom: 10px;
    }

    header a {
        margin: 0 10px;
        color: #fff;
        text-decoration: none;
        font-weight: bold;
        background-color: #3a0202;
        padding: 8px 16px;
        border-radius: 6px;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    header a:hover {
        background-color: #5c0a0a;
        transform: scale(1.05);
    }

    .form-tarefa {
        background-color: #ffffff;
        padding: 30px;
        border-radius: 12px;
        max-width: 500px;
        margin: 0 auto 40px auto;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        display: flex;
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }


    .form-tarefa input {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 16px;
    }

    .form-tarefa button {
        width: 100%;
        padding: 12px;
        background-color: #3a0202;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .form-tarefa button:hover {
        background-color: #5c0a0a;
        transform: scale(1.03);
    }

    .lista-tarefas {
        max-width: 600px;
        margin: 0 auto;
    }

    .lista-tarefas h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #fff;
    }

    .lista-tarefas ul {
        list-style: none;
        padding: 0;
    }

    .lista-tarefas li {
        background-color: rgba(255, 255, 255, 0.95);
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(58, 2, 2, 0.1);
    }

    .lista-tarefas li strong {
        color: #3a0202;
        font-size: 18px;
    }

    .lista-tarefas li select {
        margin-top: 8px;
        padding: 6px;
        font-size: 14px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }

    .lista-tarefas li a {
        color: #3a0202;
        font-weight: bold;
        text-decoration: none;
        margin-left: 10px;
    }

    .lista-tarefas li a:hover {
        text-decoration: underline;
    }
    </style>
</head>

<body>
    <header>
        <h1>📋 Minhas Tarefas</h1>
        <a href="configuracoes.php">⚙️ Configurações</a>
        <a href="logout.php">🚪 Sair</a>
    </header>

    <main>
        <section class="form-tarefa">
            <form method="POST">
                <input type="text" name="titulo" placeholder="Título da tarefa" required>
                <input type="text" name="descricao" placeholder="Descrição" required>
                <button type="submit">➕ Adicionar</button>
            </form>
        </section>

        <section class="lista-tarefas">
            <h2>🗂️ Suas Tarefas</h2>
            <ul>
                <?php while ($t = $tarefas->fetch_assoc()): ?>
                <li>
                    <strong><?= htmlspecialchars($t['titulo']) ?></strong><br>
                    <?= htmlspecialchars($t['descricao']) ?><br>
                    Status atual: <strong><?= htmlspecialchars($t['status']) ?></strong><br>

                    <form action="mudar_status.php" method="get" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                        <select name="status" onchange="this.form.submit()">
                            <option value="Pendente" <?= $t['status'] === "Pendente" ? "selected" : "" ?>>Pendente
                            </option>
                            <option value="Em andamento" <?= $t['status'] === "Em andamento" ? "selected" : "" ?>>Em
                                andamento</option>
                            <option value="Concluída" <?= $t['status'] === "Concluída" ? "selected" : "" ?>>Concluída
                            </option>
                        </select>
                    </form>
                    |
                    <a href="editar_tarefa.php?id=<?= $t['id'] ?>">✏️ Editar</a> |
                    <a href="excluir_tarefa.php?id=<?= $t['id'] ?>" onclick="return confirm('Excluir esta tarefa?')">🗑️
                        Excluir</a>
                </li>
                <?php endwhile; ?>
            </ul>
        </section>
    </main>
</body>

</html>