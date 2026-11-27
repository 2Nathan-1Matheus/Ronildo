<?php
// Cole aqui os links dos vídeos do YouTube (entre as aspas).
$video1 = "https://www.youtube.com/watch?v=D2o29-kODQo";
$video2 = "https://www.youtube.com/watch?v=i7QwQPiAa0A";

// Transforma um link do YouTube em código de vídeo. Devolve '' se o link não servir.
function codigo_youtube($link) {
    if (preg_match('#^https://(www\.)?(youtube\.com/(watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})#', trim($link), $m)) {
        return $m[4];
    }
    return '';
}

$titulo = 'Curso';
require 'topo.php';
?>
<div class="faixa"><div class="container conteudo"><h1>Curso</h1></div></div>

<div class="container conteudo py-4">
  <h2 class="h4">1. O que é sedentarismo</h2>
  <p>É o estilo de vida com pouco movimento. A Organização Mundial da Saúde recomenda de 150 a 300 minutos
  de atividade física moderada por semana para adultos.</p>

  <h2 class="h4">2. Benefícios do esporte</h2>
  <ul>
    <li>Fortalece coração, ossos e músculos.</li>
    <li>Ajuda a controlar o peso e o açúcar no sangue.</li>
    <li>Melhora o sono, o humor e diminui o estresse.</li>
    <li>Ensina trabalho em equipe, respeito e disciplina.</li>
  </ul>

  <h2 class="h4">3. Doenças ligadas ao sedentarismo</h2>
  <p>Obesidade, diabetes tipo 2, pressão alta, doenças do coração e também ansiedade e depressão.</p>

  <h2 class="h4">4. Como começar</h2>
  <p>Escolha uma atividade de que você goste, comece devagar (20 a 30 minutos), aumente aos poucos,
  hidrate-se e, se tiver alguma doença, converse com um médico antes.</p>

  <h2 class="h4 mt-4">Vídeos</h2>
  <div class="row g-3">
    <?php foreach ([$video1, $video2] as $n => $link): ?>
      <?php $codigo = codigo_youtube($link); ?>
      <div class="col-12 col-md-6">
        <div class="ratio ratio-16x9 bg-white border rounded">
          <?php if ($codigo !== ''): ?>
            <iframe src="https://www.youtube.com/embed/<?= e($codigo) ?>" title="Vídeo <?= $n + 1 ?>" allowfullscreen></iframe>
          <?php else: ?>
            <div class="d-flex align-items-center justify-content-center text-muted">Vídeo <?= $n + 1 ?> (em breve)</div>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <a class="btn btn-laranja btn-lg mt-4" href="prova.php">Fazer a prova</a>
</div>
</body></html>
