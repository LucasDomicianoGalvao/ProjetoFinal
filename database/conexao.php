<?php
try {
    // caminho absoluto para o arquivo banco.db
    $arquivo = __DIR__ . '/banco.db';

    // garante que a pasta existe
    if (!file_exists(__DIR__)) {
        mkdir(__DIR__, 0777, true);
    }

    // cria/abre o banco
    $pdo = new PDO('sqlite:' . $arquivo);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Duas variáveis apontando para a mesma conexão (compatibilidade)
    $conexao = $pdo;
    $db = $pdo;

} catch (PDOException $e) {
    die("Erro ao conectar ao banco: " . $e->getMessage());
}
