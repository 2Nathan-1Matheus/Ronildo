<?php
$pagina = 'inicio';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div>
    <span class="hero-tag"><?= ico('activity') ?>Educação Física · Esporte e Saúde</span>
    <h1>Importância do esporte na vida humana</h1>
    <p class="lead">Mexer o corpo é uma das decisões mais simples e mais eficientes para viver melhor. Aqui você estuda o tema em cinco módulos e depois testa o que aprendeu.</p>
    <div class="hero-actions">
      <a class="btn-eh" href="curso.php">Começar o curso <?= ico('arrow') ?></a>
      <a class="btn-eh is-outline" href="prova.php">Ir para a prova</a>
    </div>
  </div>
  <div class="hero-art" aria-hidden="true">
    <svg viewBox="0 0 300 300" fill="none">
      <path d="M150 232c-6-5-70-47-70-103 0-25 19-44 42-44 14 0 22 6 28 16 6-10 14-16 28-16 23 0 42 19 42 44 0 56-64 98-70 103Z" fill="#EAF2EC"/>
      <path class="pulse-line" d="M30 150h64l18-46 28 96 24-70 14 20h92" stroke="#477A59" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </div>
</section>

<section class="section">
  <h2>Muita gente se move menos do que deveria</h2>
  <div class="row g-3">
    <div class="col-md-4"><div class="stat"><span class="stat-num">150 min</span><p>de atividade moderada por semana é o mínimo que a OMS recomenda para adultos.</p></div></div>
    <div class="col-md-4"><div class="stat"><span class="stat-num">3 em 10</span><p>adultos no mundo não chegam a esse mínimo, segundo estimativas da OMS.</p></div></div>
    <div class="col-md-4"><div class="stat"><span class="stat-num">8 em 10</span><p>adolescentes de 11 a 17 anos se movimentam menos do que o recomendado.</p></div></div>
  </div>
  <p class="source-note">Fonte: Organização Mundial da Saúde (diretrizes de atividade física e estimativas globais). Os percentuais variam a cada atualização; confira os mais recentes no site da OMS.</p>
</section>

<section class="section">
  <h2>Nasceu da prática e da preocupação</h2>
  <div class="row g-3">
    <div class="col-md-4"><div class="card-eh h-100"><h3 class="mt-0">A experiência do grupo</h3><p>Quem pratica esporte sente a diferença no humor, na disposição, na concentração e no convívio com os colegas. Foi isso que vimos de perto e queremos compartilhar.</p></div></div>
    <div class="col-md-4"><div class="card-eh h-100"><h3 class="mt-0">Os benefícios do esporte</h3><p>Coração, ossos e músculos mais fortes, sono melhor, menos estresse e mais amizades. O esporte cuida do corpo e da cabeça ao mesmo tempo.</p></div></div>
    <div class="col-md-4"><div class="card-eh h-100"><h3 class="mt-0">A onda de sedentarismo</h3><p>Telas, transporte motorizado e rotinas paradas fazem muita gente passar quase o dia inteiro sentada. Isso aumenta o risco de diabetes tipo 2, hipertensão, obesidade e doenças do coração.</p></div></div>
  </div>
</section>

<section class="section">
  <h2>Estude, teste, confira</h2>
  <div class="row g-3">
    <div class="col-md-4"><div class="card-eh step-card"><span class="icon-badge"><?= ico('book') ?></span><h3>Curso</h3><p>Cinco módulos curtos sobre sedentarismo, benefícios e como começar.</p><a class="link-arrow" href="curso.php">Acessar o curso <?= ico('arrow') ?></a></div></div>
    <div class="col-md-4"><div class="card-eh step-card"><span class="icon-badge"><?= ico('clipboard') ?></span><h3>Prova</h3><p>Dez questões sorteadas de um banco de trinta.</p><a class="link-arrow" href="prova.php">Fazer a prova <?= ico('arrow') ?></a></div></div>
    <div class="col-md-4"><div class="card-eh step-card"><span class="icon-badge"><?= ico('chart') ?></span><h3>Resultados</h3><p>Placar, revisão com explicações e histórico das suas provas.</p><a class="link-arrow" href="resultados.php">Ver resultados <?= ico('arrow') ?></a></div></div>
  </div>
</section>

<blockquote class="quote">
  <p><b>Sabedoria também é importante em tudo.</b></p>
  <footer>Por isso o site ensina antes de cobrar: quem entende o que o esporte faz pelo corpo tem mais motivos e mais escolhas para se mexer.</footer>
</blockquote>
<?php require __DIR__ . '/includes/footer.php'; ?>
