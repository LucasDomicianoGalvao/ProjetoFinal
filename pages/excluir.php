<?php
require_once "../database/conexao.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID inválido!");
}

$stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->execute([$id]);

header("Location: listar.php");
exit;
