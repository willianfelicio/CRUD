<?php
// Incluir arquivo de configuração do banco de dados
include("../config/db.php"); // O include mostra um aviso caso o arquivo não seja encontrado, sem cair o sistema.

// Verificar se a requisição é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

// Obter o ID do produto a ser excluído
$id = intval($_POST['id']);

// Variável para controlar o sucesso da operação
$sucesso = false;

// Excluir produto do banco de dados
$sql = "DELETE FROM produtos WHERE id = $id";

// Executar a query e verificar o resultado
if ($conn->query($sql) === TRUE) {
    $sucesso = true;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Excluir Produto</title>
    <link rel="stylesheet" href="../css/produtos.css">
</head>

<body>

    <div class="container">

        <h1>Exclusão</h1>

        <?php if ($sucesso) { ?>
        <!-- SE A EXCLUSÃO FOR BEM-SUCEDIDA, EXIBE MENSAGEM DE SUCESSO -->
        <p style="text-align:center; color:rgb(180, 213, 226);">
            Produto excluído com sucesso!
        </p>
        <?php } else { ?>
        <!-- SE HOUVE UM ERRO NA EXCLUSÃO, EXIBE MENSAGEM DE ERRO -->
        <p style="text-align:center; color:red;">
            Erro ao excluir produto.
        </p>
        <?php } ?>

        <!-- Botão para voltar à página de listagem de produtos -->
        <form action="listar.php" method="post">
            <button type="submit" class="salvar">Voltar</button>
        </form>

    </div>

</body>

</html>