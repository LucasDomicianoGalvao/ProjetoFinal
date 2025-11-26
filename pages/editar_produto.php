<?php
require_once("../database/conexao.php");

if (!isset($_GET['id'])) {
    die("ID do produto não informado.");
}

$id = $_GET['id'];

// Buscar produto no banco
$sql = "SELECT * FROM produtos WHERE id = :id";
$stmt = $conexao->prepare($sql);
$stmt->bindValue(":id", $id, PDO::PARAM_INT);
$stmt->execute();

$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    die("Produto não encontrado.");
}

// Se enviou o formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $preco = $_POST["preco"];
    $categoria = $_POST["categoria"];
    $descricao = $_POST["descricao"];

    $sqlUpdate = "UPDATE produtos SET 
                    nome = :nome,
                    preco = :preco,
                    categoria = :categoria,
                    descricao = :descricao
                  WHERE id = :id";

    $stmtUpdate = $conexao->prepare($sqlUpdate);
    $stmtUpdate->bindValue(":nome", $nome);
    $stmtUpdate->bindValue(":preco", $preco);
    $stmtUpdate->bindValue(":categoria", $categoria);
    $stmtUpdate->bindValue(":descricao", $descricao);
    $stmtUpdate->bindValue(":id", $id, PDO::PARAM_INT);

    if ($stmtUpdate->execute()) {
        header("Location: listar_produto.php?msg=Produto atualizado");
        exit;
    } else {
        echo "Erro ao atualizar produto.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<div class="container">
    <h1>Editar Produto</h1>

    <div class="card form-card">

        <form method="POST">

            <input type="text" name="nome" placeholder="Nome" required
                   value="<?= htmlspecialchars($produto['nome']) ?>">

            <input type="number" step="0.01" name="preco" placeholder="Preço" required
                   value="<?= htmlspecialchars($produto['preco']) ?>">

            <input type="text" name="categoria" placeholder="Categoria" required
                   value="<?= htmlspecialchars($produto['categoria']) ?>">

            <input type="text" name="descricao" placeholder="Descrição" required
                   value="<?= htmlspecialchars($produto['descricao']) ?>">

            <button class="btn" type="submit">Salvar Alterações</button>
        </form>

        <a class="btn back" href="listar_produto.php">Voltar</a>

    </div>
</div>

</body>
</html>
