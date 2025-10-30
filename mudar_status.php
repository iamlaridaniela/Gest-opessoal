<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit();
}

$id = intval($_GET["id"]);
$status = $_GET["status"] ?? "";

$validos = ["Pendente", "Em andamento", "Concluída"];

if (in_array($status, $validos)) {
  $stmt = $conn->prepare("UPDATE tarefas SET status = ? WHERE id = ? AND usuario_id = ?");
  $stmt->bind_param("sii", $status, $id, $_SESSION["user_id"]);
  $stmt->execute();
}

// ✅ Redireciona de volta para a página de tarefas
header("Location: tarefas.php");
exit();