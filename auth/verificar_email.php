<?php
session_start();

// Incluir conexão com o banco de dados
require_once __DIR__ . '/../config/db.php'; // require_once inclui o arquivo obrigatório; se não encontrado o sistema cai.

// Verificar conexão
if (!isset($conn) || $conn->connect_error) {
    die("Erro na conexão com o banco");
}

// Obter o email do formulário
$email = trim($_POST['email'] ?? '');

// Validação básica
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['erro'] = "email";
    header("Location: ../pages/esqueci_senha.php");
    exit();
}

// Preparar consulta
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

// Obter resultado
$result = $stmt->get_result(); //O método get_result() não tem relação com HTTP GET, ele apenas retorna os dados da consulta no banco.
$existe = ($result->num_rows > 0);

// Fechar conexões
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/estilo.css">
    <title>Atualizar Senha</title>
</head>

<body>

    <div class="container">

        <!-- Exibir formulário de nova senha ou mensagem de erro -->
        <?php if($existe){ ?>
        <!-- SE O EMAIL EXISTIR, EXIBE O FORMULÁRIO DE NOVA SENHA -->

        <form action="../auth/atualizar_senha.php" method="POST">

            <h1>Nova Senha</h1>

            <!-- Enviar o email como campo oculto para a próxima etapa -->
            <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">

            <!-- CAMPO PARA DIGITAR A NOVA SENHA -->
            <div class="input-box">
                <input type="password" name="nova_senha" placeholder="Digite sua nova senha" required>
            </div>

            <!-- BOTÃO PARA ENVIAR O FORMULÁRIO DE ATUALIZAÇÃO DE SENHA -->
            <button class="Login" type="submit">Atualizar Senha</button>

        </form>

        <?php } else { ?>
        <!-- SE O EMAIL NÃO EXISTIR, EXIBE MENSAGEM DE ERRO -->

        <h1>Email não encontrado</h1>

        <!-- LINK PARA VOLTAR AO FORMULÁRIO DE ESQUECI MINHA SENHA -->
        <div class="registre-link">

            <!-- FORMULÁRIO PARA VOLTAR AO FORMULÁRIO DE ESQUECI MINHA SENHA -->
            <form action="../pages/esqueci_senha.php" method="POST">
                <button class="Login" type="submit">Tentar novamente</button>
            </form>
        </div>

        <?php } ?>

    </div>

</body>

</html>