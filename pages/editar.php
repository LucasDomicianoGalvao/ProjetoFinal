<?php
require_once "../database/conexao.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID inválido!");
}

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    die("Usuário não encontrado!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];

    $update = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
    $update->execute([$nome, $email, $id]);

    header("Location: listar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/estilo.css">
    <title>Editar Usuário</title>
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Editar Usuário</h2>

        <form method="POST">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?= $usuario['nome'] ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?= $usuario['email'] ?>" required>

            <button class="btn" type="submit">Salvar</button>
        </form>
    </div>
</div>
</body>
</html>
