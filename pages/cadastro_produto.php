<?php
require_once "../database/conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $preco = $_POST["preco"];
    $categoria = $_POST["categoria"];
    $descricao = $_POST["descricao"];

    $sql = "INSERT INTO produtos (nome, preco, categoria, descricao)
            VALUES ('$nome', '$preco', '$categoria', '$descricao')";

    $conexao->query($sql);

    header("Location: listar_produto.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<div class="container">
<h1>Cadastrar Produto</h1>

<form method="POST">
    <label>Nome:</label>
    <input type="text" name="nome" required>

    <label>Preço:</label>
    <input type="number" step="0.01" name="preco" required>

    <label>Categoria:</label>
    <input type="text" name="categoria">

    <label>Descrição:</label>
    <textarea name="descricao"></textarea>

    <button type="submit">Cadastrar</button>
</form>
<a class="btn back" href="../index.php">Voltar</a>
</div>
</body>
</html>
