<?php
// Variavel esperada: $pagina (inicio|curso|prova|resultados)
$abas = ['inicio' => ['index.php', 'Início'], 'curso' => ['curso.php', 'Curso'], 'prova' => ['prova.php', 'Prova'], 'resultados' => ['resultados.php', 'Resultados']];

/** Ícones SVG (traço) usados no site. */
if (!function_exists('ico')) {
    function ico(string $nome): string {
        static $p = [
            'heart'    => '<path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7Z"/>',
            'activity' => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
            'book'     => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5v14Z"/><path d="M20 17v4H6.5a2.5 2.5 0 0 1 0-4"/>',
            'clipboard'=> '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
            'chart'    => '<path d="M3 3v18h18"/><path d="M7 15v3M12 9v9M17 5v13"/>',
            'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'check'    => '<path d="M20 6 9 17l-5-5"/>',
            'x'        => '<path d="M18 6 6 18M6 6l12 12"/>',
            'chevron'  => '<path d="m6 9 6 6 6-6"/>',
            'shuffle'  => '<path d="M16 3h5v5M4 20 21 3M21 16v5h-5M15 15l6 6M4 4l5 5"/>',
            'clock'    => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
            'repeat'   => '<path d="m17 2 4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14M7 22l-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>',
            'alert'    => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>',
            'play'     => '<circle cx="12" cy="12" r="10"/><path d="m10 8 6 4-6 4V8Z"/>',
        ];
        return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . ($p[$nome] ?? '') . '</svg>';
    }
}
?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Importância do esporte na vida humana</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:opsz,wght@6..12,400;6..12,600;6..12,700;6..12,800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body>
<header class="site-header">
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="index.php"><span class="brand-mark"><?= ico('heart') ?></span>Esporte &amp; Saúde</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menuPrincipal">
        <ul class="navbar-nav ms-auto">
          <?php foreach ($abas as $k => [$url, $rotulo]): ?>
            <li class="nav-item">
              <a class="nav-link<?= $pagina === $k ? ' active' : '' ?>" href="<?= $url ?>"<?= $pagina === $k ? ' aria-current="page"' : '' ?>><?= $rotulo ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </nav>
</header>
<main class="container py-4 py-md-5">
