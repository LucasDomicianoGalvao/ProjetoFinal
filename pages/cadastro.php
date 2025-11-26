<?php
require_once "../database/conexao.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST["nome"] ?? "";
    $email = $_POST["email"] ?? "";
    $senha = $_POST["senha"] ?? "";

    if ($nome && $email && $senha) {
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = $conexao->prepare($sql);
        $stmt->execute([$nome, $email, $senha]);
        $mensagem = "Usuário cadastrado com sucesso!";
    } else {
        $mensagem = "Preencha todos os campos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<div class="container">
    <h1>Cadastrar Usuário</h1>

    <div class="card form-card">
        <?php if ($mensagem): ?>
            <p class="msg"><?= $mensagem ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="nome" placeholder="Nome completo" required>
            <input type="email" name="email" placeholder="E-mail" required>
            <input type="password" name="senha" placeholder="Senha" required>

            <button class="btn" type="submit">Cadastrar</button>
        </form>

        <a class="btn back" href="../index.php">Voltar</a>
    </div>
</div>

</body>
</html>
