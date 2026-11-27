<?php
// Conexão com o MySQL. Se o seu usuário/senha forem diferentes, mude aqui.
$pdo = new PDO('mysql:host=localhost;dbname=simulado_db;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
