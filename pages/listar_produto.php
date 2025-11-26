<?php
require_once("../database/conexao.php");

$sql = "SELECT * FROM produtos";
$stmt = $conexao->query($sql);
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Produtos</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<div class="container">
    <h1>Lista de Produtos</h1>

    <div class="card">
        <?php if (empty($produtos)): ?>
            <p>Nenhum produto cadastrado.</p>
        <?php else: ?>
            <table class="tabela">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Preço</th>
                    <th>Categoria</th>
                    <th>Descrição</th>
                    <th>Ações</th>
                </tr>

                <?php foreach ($produtos as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['id']) ?></td>
                    <td><?= htmlspecialchars($p['nome']) ?></td>
                    <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                    <td><?= htmlspecialchars($p['categoria']) ?></td>
                    <td><?= htmlspecialchars($p['descricao']) ?></td>

                    <td style="text-align:center;">
                        <a class="btn small" href="editar_produto.php?id=<?= $p['id'] ?>">
                            Editar
                        </a>

                        <a class="btn small delete" 
                           href="excluir_produto.php?id=<?= $p['id'] ?>" 
                           onclick="return confirm('Deseja excluir este produto?')">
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
