<?php
// Inicio da sessão
session_start();

// Incluir conexão com o banco de dados
require_once __DIR__ . '/../config/db.php'; // require_once inclui o arquivo obrigatório; se não encontrado o sistema cai.

// Receber dados via POST
$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');

// Validação básica
if (empty($email) || empty($senha)) {
    $_SESSION['erro'] = "campos";
    header("Location: ../index.php");
    exit();
}

// Preparar consulta
$stmt = $conn->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

// Verificar usuário
if ($result->num_rows === 1) {
    $usuario = $result->fetch_assoc();

    // Verificar senha
    if (password_verify($senha, $usuario['senha'])) {
        
        // Login bem-sucedido, armazenar informações na sessão
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];

        // Redirecionar para o dashboard
        header("Location: ../pages/dashboard.php");
        exit();

        // Fechar a conexão
    } else {
        $_SESSION['erro'] = "senha";
        header("Location: ../pages/senha_incorreta.php");
        exit();
    }

    // Fechar a conexão
} else {
    $_SESSION['erro'] = "usuario";
    header("Location: ../pages/senha_incorreta.php");
    exit();
}
?>