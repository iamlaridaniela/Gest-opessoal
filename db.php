<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "gestaopessoal";

// Cria a conexão
$conn = mysqli_connect($servername, $username, $password, $database);

// Verifica a conexão
if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}
?>
