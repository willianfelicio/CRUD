<?php
// Incluir arquivo de configuração do banco de dados
include "../config/db.php"; // O include mostra um aviso caso o arquivo não seja encontrado, sem cair o sistema.

// Verificar se a requisição é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

// Obter dados do formulário
$nome = $_POST['nome'];
$preco = $_POST['preco'];
$descricao = $_POST['descricao'];

// Variável para controlar o sucesso da operação
$sql = "INSERT INTO produtos (nome, preco, descricao) VALUES ('$nome', '$preco', '$descricao')";

// Executar a query para inserir o produto no banco de dados
$conn->query($sql);
?>


<form id="f" action="listar.php" method="POST"></form>
<script>
document.getElementById('f').submit(); // Submete o formulário automaticamente para redirecionar usando POST
</script>