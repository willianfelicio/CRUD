<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/produtos.css">
    <title>Cadastro Item</title>
</head>

<body>
    <div class="container">

        <!--Formulário para cadastrar um novo produto, enviando os dados para salvar.php-->
        <form method="POST" action="salvar.php">

            <!--Campo para o nome do produto-->
            <div class="input-box">
                <input name="nome" placeholder="Nome"><br>
            </div>

            <!--Campo para o preço do produto-->
            <div class="input-box">
                <input name="preco" placeholder="Preço"><br>
            </div>

            <!--Campo para a descrição do produto-->
            <div class="input-box">
                <textarea name="descricao" placeholder="Descrição"></textarea><br>
            </div>

            <!--Botão para enviar o formulário e salvar o produto-->
            <button class="salvar" type="submit">Salvar</button>
        </form>
    </div>
</body>

</html>