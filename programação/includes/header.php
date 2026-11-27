<?php
// Variavel esperada: $pagina (inicio|curso|prova|resultados)
$abas = ['inicio' => ['index.php', 'Início'], 'curso' => ['curso.php', 'Curso'], 'prova' => ['prova.php', 'Prova'], 'resultados' => ['resultados.php', 'Resultados']];
?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Importância do esporte na vida humana</title>
</head>
<body>
<header>
  <strong>Esporte &amp; Vida</strong>
  <nav>
    <?php foreach ($abas as $k => [$url, $rotulo]): ?>
      <a href="<?= $url ?>"<?= $pagina === $k ? ' aria-current="page"' : '' ?>><?= $pagina === $k ? "[$rotulo]" : $rotulo ?></a>
    <?php endforeach; ?>
  </nav>
  <hr>
</header>
<main>
