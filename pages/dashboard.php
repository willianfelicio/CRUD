<?php
// Início da sessão
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit();
}

// Obtém o nome do usuário
$nome = $_SESSION['nome'];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/estilo.css">
    <title>Dashboard</title>
</head>

<body>

    <div class="container">

        <h1>Bem-vindo, <?= htmlspecialchars($nome) ?>!</h1> <!-- Exibe o nome do usuário de forma segura -->

        <div class="menu">

            <!-- Link para a página de produtos -->
            <form action="../produtos/listar.php" method="POST" style="width: 100%; margin-bottom: 10px;">
                <button class="Login" type="submit">Produtos</button>
            </form>

            <!-- Link para a página de categorias -->
            <form action="../auth/logout.php" method="POST">
                <button class="Login" type="submit">Sair</button>
            </form>

        </div>

    </div>

</body>

</html>