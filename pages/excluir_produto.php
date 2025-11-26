<?php
require_once("../database/conexao.php");

if (!isset($_GET['id'])) {
    die("ID do produto não informado.");
}

$id = $_GET['id'];

$sql = "DELETE FROM produtos WHERE id = :id";
$stmt = $conexao->prepare($sql);
$stmt->bindValue(":id", $id, PDO::PARAM_INT);

if ($stmt->execute()) {
    header("Location: listar_produto.php?msg=Produto excluído com sucesso");
    exit;
} else {
    echo "Erro ao excluir produto.";
}
