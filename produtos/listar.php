<?php
// Inicia Sessão
session_start();
// Incluir arquivo de configuração do banco de dados
require_once __DIR__ . '/../config/db.php'; // require_once inclui o arquivo obrigatório; se não encontrado o sistema cai.

// Verificar se o usuário está logado, caso contrário, redirecionar para a página de login
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit();
}

// Consulta para listar produtos
$sql = "SELECT * FROM produtos";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Produtos</title>
    <link rel="stylesheet" href="../css/produtos.css">
</head>

<body>

    <!-- Link para o menu do dashboard -->
    <a href="../pages/dashboard.php" class="menu">Menu</a>

    <div class="container">

        <h1>Lista de Produtos</h1>

        <!-- Link para a página de cadastro de produtos -->
        <a href="cadastrar.php" class="btn">+ Cadastrar Produto</a>

        <!-- Tabela para exibir os produtos cadastrados -->
        <table>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Ações</th>
            </tr>

            <?php while($produto = $result->fetch_assoc()){ ?>
            <!-- Loop para exibir cada produto da consulta, usando fetch_assoc para obter os dados como um array associativo -->

            <!-- Exibir os dados do produto em cada linha da tabela, com opções para editar e excluir -->
            <tr>
                <td><?= $produto['id'] ?></td>
                <td><?= $produto['nome'] ?></td>
                <td>R$ <?= $produto['preco'] ?></td>
                <td>

                    <!-- Formulário para editar o produto, enviando o ID do produto via POST para a página de edição -->
                    <form action="editar.php" method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                        <button type="submit">Editar</button>
                    </form>

                    <!-- Formulário para excluir o produto, enviando o ID do produto via POST para a página de exclusão, com um alerta de confirmação -->
                    <form action="deletar.php" method="POST" style="display:inline;"
                        onsubmit="return confirmarExclusao();">
                        <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                        <button type="submit">Excluir</button>
                    </form>

                </td>
            </tr>
            <?php } ?>

        </table>

    </div>

    <!-- Script para confirmar exclusão de produto -->
    <script>
    function confirmarExclusao() {
        return confirm("Tem certeza que deseja excluir?");
    }
    </script>

</body>

</html>