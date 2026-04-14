<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-compatible" content="IE=edge">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/estilo.css">
    <title>Tela de Login</title>
</head>

<body>
    <main class="container">
        <!-- Container principal da página -->

        <!-- Formulário de login -->
        <form method="POST" action="auth/validar_login.php">

            <h1><i>REALIZE O ACESSO</i></h1>

            <!-- Campo para o email do usuário -->
            <div class="input-box">
                <input type="email" name="email" placeholder="Usuário" required>
                <i class="bx bxs-user"></i>
            </div>

            <!-- Campo para a senha do usuário -->
            <div class="input-box">
                <input type="password" name="senha" placeholder="Senha" required>
                <i class="bx bxs-lock-alt"></i>
            </div>

            <!-- Opção para lembrar a senha e link para recuperação de senha -->
            <div class="remember-forgots">
                <label>
                    <input type="checkbox">Lembrar senha
                </label>
                <a href="pages/esqueci_senha.php">Esqueci a senha</a>
            </div>

            <!-- Botão para submeter o formulário e realizar o login -->
            <button class="Login" type="submit">ENTRAR</button>

            <!-- Link para a página de cadastro de novos usuários -->
            <div class="registre-link">
                <p>Não Possui Conta ? <a href="pages/cadastro.php">Cadastre-se</a></p>
            </div>

        </form>

    </main>

</body>

</html>