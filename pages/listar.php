<?php
require_once __DIR__ . '/../database/conexao.php';

$pdo = $conexao ?? $db;

try {
    $stmt = $pdo->query("SELECT * FROM usuarios ORDER BY id DESC");
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Erro ao consultar usuários: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuários</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<div class="container">
    <h1>Lista de Usuários</h1>

    <div class="card">
        <?php if (empty($usuarios)): ?>
            <p>Nenhum usuário cadastrado.</p>
        <?php else: ?>
            <table class="tabela">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>

                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['id']) ?></td>
                    <td><?= htmlspecialchars($u['nome']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>

                    <td style="text-align:center;">
                        <a class="btn small" href="editar.php?id=<?= $u['id'] ?>">Editar</a>
                        <a class="btn small delete" 
                           href="excluir.php?id=<?= $u['id'] ?>"
                           onclick="return confirm('Tem certeza que deseja excluir?')">
                           Excluir
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <a class="btn back" href="../index.php">Voltar</a>
    </div>
</div>

</body>
</html>
