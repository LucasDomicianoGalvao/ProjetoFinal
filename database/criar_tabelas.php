<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'conexao.php';

try {
    $sql = "
        CREATE TABLE IF NOT EXISTS usuarios (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome TEXT NOT NULL,
            email TEXT NOT NULL,
            senha TEXT NOT NULL
        );
    ";

    $db->exec($sql);

    echo "Tabelas criadas com sucesso!";
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
