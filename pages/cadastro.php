<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/estilo.css">
    <title>Cadastro</title>
</head>

<body>

    <!-- Página para cadastro de usuário -->
    <main class="container">

        <!-- Formulário de cadastro -->
        <form action="../actions/salvar_usuario.php" method="POST">

            <h1>Cadastro de Usuário</h1>

            <!-- Nome -->
            <div class="input-box">
                <input type="text" name="nome" placeholder="Nome" required>
            </div>

            <!-- Email -->
            <div class="input-box">
                <input type="email" name="email" placeholder="Email" required>
            </div>

            <!-- Senha -->
            <div class="input-box">
                <input type="password" name="senha" placeholder="Senha" required>
            </div>

            <!-- Botão cadastrar -->
            <button class="Login" type="submit">Cadastrar</button>

        </form>

        <!-- Área de login -->
        <div class="registre-link">
            <p>Já possui conta? <a href="../index.php">Entrar</a></p>
        </div>

    </main>

</body>

</html>