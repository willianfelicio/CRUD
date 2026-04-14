<?php
// Incluir configuração do banco de dados
include("../config/db.php"); // O include mostra um aviso caso o arquivo não seja encontrado, sem cair o sistema. O require_once é mais seguro, pois se o arquivo não for encontrado, o sistema para de funcionar, evitando erros posteriores.

// Verificar requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ?>
<!-- Redirecionar para a página de listagem de produtos usando um formulário POST -->
<form id="f" action="listar.php" method="POST"></form>
<script>
document.getElementById('f').submit(); // Submete o formulário automaticamente para redirecionar usando POST
</script>
<?php
    exit;
}

// Obter dados do formulário
$id = intval($_POST['id']);
$nome = $conn->real_escape_string($_POST['nome']);
$preco = $conn->real_escape_string($_POST['preco']);

// Variável para controlar o sucesso da operação
$sucesso = false;

// Atualizar produto no banco de dados
$sql = "UPDATE produtos 
        SET nome = '$nome', preco = '$preco' 
        WHERE id = $id";

// Executar a query e verificar o resultado
if ($conn->query($sql)) {
    $sucesso = true;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Atualizar Produto</title>
    <link rel="stylesheet" href="../css/produtos.css">
</head>

<body>

    <div class="container">

        <h1>Atualização</h1>

        <?php if ($sucesso) { ?>
        <!-- SE A ATUALIZAÇÃO FOR BEM-SUCEDIDA, EXIBE MENSAGEM DE SUCESSO -->

        <p style="text-align:center; color:rgb(180, 213, 226);">
            Produto atualizado com sucesso!
        </p>

        <?php } else { ?>
        <!-- SE HOUVE UM ERRO NA ATUALIZAÇÃO, EXIBE MENSAGEM DE ERRO -->

        <p style="text-align:center; color:red;">
            Erro ao atualizar produto.
        </p>
        <?php } ?>

        <!-- Botão para voltar à listagem de produtos -->
        <form action="listar.php" method="post">
            <button type="submit" class="salvar">Voltar</button>
        </form>

    </div>

</body>

</html>