<?php
// Cria o banco e as tabelas a partir de database/schema.sql. Rode uma vez e APAGUE este arquivo.
require __DIR__ . '/includes/config.php';
header('Content-Type: text/plain; charset=utf-8');
try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec(file_get_contents(__DIR__ . '/database/schema.sql'));
    echo "Banco 'esporte_vida' criado com sucesso.\nAgora apague o arquivo instalar.php e abra index.php.";
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Erro: ' . $e->getMessage();
}
