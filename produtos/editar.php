<?php
// Incluir arquivo de configuração do banco de dados
include("../config/db.php"); // O include mostra um aviso caso o arquivo não seja encontrado, sem cair o sistema.

// Verificar se a requisição é POST e se o ID do produto está presente
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    ?>
<!-- Redirecionar para a página de listagem de produtos usando um formulário POST -->
<form id="f" action="listar.php" method="POST"></form>

<script>
document.getElementById('f').submit(); // Submete o formulário automaticamente para redirecionar usando POST
</script>

<?php
    exit;
}

// Obter o ID do produto a ser editado
$id = intval($_POST['id']);

// Buscar produto no banco de dados
$sql = "SELECT * FROM produtos WHERE id = $id";
$result = $conn->query($sql);

// Verificar se o produto foi encontrado
if ($result && $result->num_rows > 0) {
    $produto = $result->fetch_assoc();
} else {
    echo "Produto não encontrado";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="../css/produtos.css">
</head>

<body>

    <div class="container">

        <h1>Editar Produto</h1>

        <!-- Formulário para editar o produto, pré-preenchido com os dados atuais do produto -->
        <form method="POST" action="atualizar.php">

            <!-- Campo oculto para armazenar o ID do produto, necessário para a atualização -->
            <input type="hidden" name="id" value="<?= $produto['id'] ?>">

            <!-- Campo para o nome do produto, pré-preenchido com o valor atual -->
            <div class="input-box">
                <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>"
                    placeholder="Nome do produto" required>
            </div>

            <!-- Campo para o preço do produto, pré-preenchido com o valor atual -->
            <div class="input-box">
                <input type="text" name="preco" value="<?= htmlspecialchars($produto['preco']) ?>" placeholder="Preço"
                    required>
            </div>

            <!-- Botão para submeter o formulário e atualizar o produto -->
            <button type="submit" class="salvar">
                Atualizar Produto
            </button>

        </form>

    </div>

</body>

</html>