<?php
// Incluir conexão com o banco de dados
require_once __DIR__ . '/../config/db.php'; // require_once inclui o arquivo obrigatório; se não encontrado o sistema cai.

// Verificar conexão
if (!isset($conn) || $conn->connect_error) {
    die("Erro na conexão com o banco");
}

// Receber dados do formulário
$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['nova_senha'] ?? '');

// Inicializar variáveis de resposta
$sucesso = false;
$mensagem = "";

// Validação básica
if (empty($email) || empty($senha)) {
    $mensagem = "Preencha todos os campos";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $mensagem = "E-mail inválido";
} else {

    // Criptografar nova senha
    $novaSenha = password_hash($senha, PASSWORD_DEFAULT);

    // Atualizar senha no banco de dados usando prepared statement para evitar SQL Injection
    $stmt = $conn->prepare("UPDATE usuarios SET senha = ? WHERE email = ?");
    $stmt->bind_param("ss", $novaSenha, $email);

    // Executar a query e verificar o resultado
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $sucesso = true;
            $mensagem = "Senha atualizada com sucesso!";
        } else {
            $mensagem = "Usuário não encontrado ou senha igual à anterior.";
        }
    } else {
        $mensagem = "Erro ao atualizar: " . $stmt->error;
    }
    // Fechar a conexão
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Atualizar Senha</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body>

    <div class="container">
        <!-- Exibir mensagem de sucesso ou erro -->
        <?php if($sucesso){ ?>

        <!-- Se a senha foi atualizada com sucesso, exibe a mensagem de sucesso -->
        <h1>Senha Atualizada</h1>

        <!-- Exibe a mensagem de sucesso centralizada -->
        <p style="text-align:center; margin-top:20px;">
            <?php echo $mensagem; ?>
        </p>

        <br>

        <!-- Botão para voltar ao login -->
        <form action="../index.php" method="post">
            <button class="Login" type="submit">Voltar para Login</button>
        </form>

        <?php } else { ?>

        <!-- Se houve um erro, exibe a mensagem de erro -->
        <h1>Erro</h1>

        <!-- Exibe a mensagem de erro centralizada -->
        <p style="text-align:center; margin-top:20px;">
            <?php echo $mensagem; ?>
        </p>

        <br>
        <!-- Link para tentar novamente -->
        <a href="../pages/esqueci_senha.php" class="Login">Tentar novamente</a>

        <?php } ?>

    </div>

</body>

</html>