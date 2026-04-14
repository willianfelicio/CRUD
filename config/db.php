<?php
// Configurações do banco de dados
$host = "localhost";
$user = "root";
$password = "";
$db = "crud_php";

// Criar conexão
$conn = new mysqli($host, $user, $password, $db);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro na conexão com o banco de dados: " . $conn->connect_error);
}

// Definir charset (evita problemas com acentos)
if (!$conn->set_charset("utf8mb4")) {
    die("Erro ao definir charset: " . $conn->error);
}
?>