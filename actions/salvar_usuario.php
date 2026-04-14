<?php
// Iniciar sessão
session_start(); 
// Incluir conexão com o banco de dados
require_once __DIR__ . '/../config/db.php'; // require_once inclui o arquivo obrigatório; se não encontrado o sistema cai.

// Verificar conexão
if (!isset($conn) || $conn->connect_error) {
    die("Erro na conexão com o banco de dados");
}

// Receber dados do formulário
$nome  = trim($_POST['nome']  ?? '');
$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');

// Validação de campos
if (empty($nome) || empty($email) || empty($senha)) {
    echo "Preencha todos os campos";
    exit();
}

// Validar formato do email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "E-mail inválido";
    exit();
}

// Verificar se email já existe
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

// Se o email já existir, informar o usuário
if ($stmt->num_rows > 0) {
    echo "Este e-mail já está cadastrado";
    $stmt->close();
    exit();
}
// Fechar statement
$stmt->close();

// Criptografar senha
$senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);

// Preparar e executar inserção
$stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nome, $email, $senhaCriptografada);

// Verificar se a execução foi bem-sucedida
if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    // Redirecionar para página de confirmação
    header("Location: confirmacao_cadastro.php");
    exit();
} else { 
    // Em caso de erro, exibir mensagem
    echo "Erro ao cadastrar: " . $stmt->error;
    $stmt->close();
    $conn->close();
}
?>