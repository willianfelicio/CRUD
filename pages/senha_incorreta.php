<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Erro de Login</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body>
    <!--Página de erro para senha incorreta-->
    <div class="container">

        <!--Título da página-->
        <h1>Senha Incorreta</h1>

        <!--Mensagem de erro para o usuário-->
        <p style="text-align:center; margin-top:20px;">
            A senha digitada está incorreta.<br>
            Tente novamente.
        </p>

        <br>

        <!--Botão para voltar para a página de login-->
        <form action="../index.php" method="POST">
            <button class="Login" type="submit">Voltar para Login</button>
        </form>

    </div>

</body>

</html>