<?php

declare(strict_types=1);

$baseDir = dirname(__DIR__);
$dataDir = $baseDir . DIRECTORY_SEPARATOR . 'data';

if (!is_dir($dataDir)) {
    mkdir($dataDir, 0777, true);
}

$dbFile = $dataDir . DIRECTORY_SEPARATOR . 'loja.sqlite';

try {
    $conexao = new PDO('sqlite:' . $dbFile);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conexao->exec('PRAGMA foreign_keys = ON;');

    $conexao->exec(
        'CREATE TABLE IF NOT EXISTS usuarios (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome VARCHAR(100) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            senha VARCHAR(255) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )'
    );

    $conexao->exec(
        'CREATE TABLE IF NOT EXISTS produtos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome VARCHAR(255) NOT NULL,
            categoria VARCHAR(50) NOT NULL DEFAULT "masculina",
            preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            imagem VARCHAR(500) NULL,
            descricao TEXT NULL,
            desconto INTEGER NOT NULL DEFAULT 0,
            avaliacao DECIMAL(3,1) NOT NULL DEFAULT 4.8,
            fornecedor VARCHAR(150) NULL,
            prazo VARCHAR(50) NOT NULL DEFAULT "15-30 dias",
            ativo INTEGER NOT NULL DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )'
    );
} catch (Throwable $exception) {
    $conexao = null;
    $dbError = $exception->getMessage();
}

if ($conexao === null) {
    throw new RuntimeException('Não foi possível inicializar o banco de dados: ' . $dbError);
}
