<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <title>Recuperar senha</title>

    <link rel="stylesheet" href="../css/estilo.css">

</head>

<body>
    <!--Página para recuperar senha-->
    <main class="container">

        <!--Formulário para o usuário digitar o email e recuperar a senha-->
        <form action="../auth/verificar_email.php" method="POST">

            <!--Título da página-->
            <h1>Recuperar Senha</h1>

            <!--Campo para o usuário digitar o email-->
            <div class="input-box">
                <input type="email" name="email" placeholder="Digite seu email" required>
            </div>

            <!--Botão para enviar o formulário-->
            <button class="Login" type="submit">Buscar</button>

        </form>

    </main>

</body>

</html>