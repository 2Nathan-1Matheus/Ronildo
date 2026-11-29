<?php
// Variavel esperada: $pagina (inicio|curso|prova|resultados)
$abas = ['inicio' => ['index.php', 'Início'], 'curso' => ['curso.php', 'Curso'], 'prova' => ['prova.php', 'Prova'], 'resultados' => ['resultados.php', 'Resultados']];
?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Importância do esporte na vida humana</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body>
<header class="border-bottom">
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand fw-semibold" href="index.php">Esporte &amp; Vida</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menuPrincipal">
        <ul class="navbar-nav ms-auto">
          <?php foreach ($abas as $k => [$url, $rotulo]): ?>
            <li class="nav-item">
              <a class="nav-link<?= $pagina === $k ? ' active fw-semibold' : '' ?>" href="<?= $url ?>"<?= $pagina === $k ? ' aria-current="page"' : '' ?>><?= $rotulo ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </nav>
</header>
<main class="container py-4 py-md-5">
