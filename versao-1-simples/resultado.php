<?php
// Só mostra o resultado que prova.php guardou na sessão. A correção não é feita aqui.
$titulo = 'Resultado';
require 'topo.php';
$r = $_SESSION['resultado'] ?? null;
?>
<div class="faixa"><div class="container conteudo"><h1>Resultado</h1></div></div>

<div class="container conteudo py-4">
<?php if (!$r): ?>
  <p>Você ainda não fez nenhuma prova.</p>
  <a class="btn btn-laranja" href="prova.php">Fazer a prova</a>
<?php else: ?>
  <?php $acertos = $r['acertos']; ?>
  <p class="fs-4 mb-1">Nota: <b><?= number_format(($acertos / 10) * 10, 1, ',', '') ?></b> de 10</p>
  <p>Acertos: <?= $acertos ?> · Erros: <?= 10 - $acertos ?> · Aproveitamento: <?= $acertos * 10 ?>%</p>
  <a class="btn btn-laranja" href="prova.php?nova=1">Fazer outra prova</a>

  <h2 class="h4 mt-4">Correção</h2>
  <?php foreach ($r['itens'] as $n => $item): ?>
    <?php $q = $item['q']; ?>
    <p class="fw-bold mt-3 mb-2"><?= $n + 1 ?>. <?= e($q['enunciado']) ?>
      <span class="badge <?= $item['acertou'] ? 'text-bg-success' : 'text-bg-danger' ?>">
        <?= $item['acertou'] ? 'Acertou' : ($item['marcou'] === '' ? 'Em branco' : 'Errou') ?></span></p>
    <?php foreach (['A', 'B', 'C', 'D'] as $letra): ?>
      <?php
        $classe = '';
        if ($letra === $q['resposta_correta']) { $classe = 'certa'; }
        elseif ($letra === $item['marcou']) { $classe = 'errada'; }
      ?>
      <div class="opcao <?= $classe ?>">
        <?= $letra ?>) <?= e($q['alternativa_' . strtolower($letra)]) ?>
        <?php if ($letra === $item['marcou']): ?> <small>(sua resposta)</small><?php endif; ?>
        <?php if ($letra === $q['resposta_correta']): ?> <small>(correta)</small><?php endif; ?>
      </div>
    <?php endforeach; ?>
    <p class="text-muted small"><?= e($q['explicacao']) ?></p>
  <?php endforeach; ?>
<?php endif; ?>
</div>
</body></html>
