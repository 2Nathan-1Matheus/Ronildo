<?php
// Parte de cima comum a todas as páginas (menu). Cada página define $titulo antes de incluir.
session_start();
function e($t) { return htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> - Esporte &amp; Vida</title>
  <link rel="stylesheet" href="bootstrap.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark menu">
  <div class="container flex-wrap">
    <a class="navbar-brand fw-bold" href="index.php">Esporte &amp; Vida</a>
    <ul class="navbar-nav flex-wrap">
      <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
      <li class="nav-item"><a class="nav-link" href="curso.php">Curso</a></li>
      <li class="nav-item"><a class="nav-link" href="prova.php">Prova</a></li>
      <li class="nav-item"><a class="nav-link" href="resultado.php">Resultado</a></li>
    </ul>
  </div>
</nav>
