<?php
require __DIR__ . '/includes/db.php';
$pagina = 'resultados';
$vid = visitante();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'limpar') {
    db()->prepare('DELETE FROM tentativas WHERE visitante_id = ?')->execute([$vid]);
    ir('resultados.php');
}

$st = db()->prepare('SELECT * FROM tentativas WHERE visitante_id = ? ORDER BY id DESC LIMIT ' . (int)MAX_HISTORICO);
$st->execute([$vid]);
$hist = $st->fetchAll();

// tentativa exibida: a pedida em ?id= ou a mais recente
$a = null;
foreach ($hist as $h) { if ($h['id'] == ($_GET['id'] ?? 0)) { $a = $h; break; } }
$a = $a ?? ($hist[0] ?? null);

$rows = []; $alts = [];
if ($a) {
    $st = db()->prepare('SELECT i.resposta, i.acertou, q.id, q.categoria, q.enunciado, q.correta, q.explicacao
                         FROM tentativa_itens i JOIN questoes q ON q.id = i.questao_id
                         WHERE i.tentativa_id = ? ORDER BY i.ordem');
    $st->execute([$a['id']]);
    $rows = $st->fetchAll();
    $ids = array_column($rows, 'id');
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $st = db()->prepare("SELECT questao_id, posicao, texto FROM alternativas WHERE questao_id IN ($in)");
    $st->execute($ids);
    foreach ($st as $r) $alts[$r['questao_id']][$r['posicao']] = $r['texto'];
}

require __DIR__ . '/includes/header.php';
?>
<?php if (!$a): ?>
<div class="card-eh is-mint empty">
  <span class="icon-badge"><?= ico('chart') ?></span>
  <h1>Nenhuma prova feita ainda</h1>
  <p>Depois de responder as <?= TOTAL_QUESTOES ?> questões você vê a nota, a revisão com explicações e o histórico das suas tentativas.</p>
  <p class="d-flex flex-wrap gap-2 justify-content-center mt-3"><a class="btn-eh" href="prova.php">Fazer a prova</a> <a class="btn-eh is-outline" href="curso.php">Estudar primeiro</a></p>
</div>

<?php else:
    $cats = [];
    foreach ($rows as $r) {
        $c =& $cats[$r['categoria']];
        $c['n'] = ($c['n'] ?? 0) + 1;
        $c['ok'] = ($c['ok'] ?? 0) + (int)$r['acertou'];
        unset($c);
    }
    $rever = [];
    foreach ($cats as $nome => $c) if ($c['ok'] < $c['n'] && isset(CAT_MODULO[$nome])) $rever[] = e($nome) . ' (' . CAT_MODULO[$nome] . ')';
    $melhor = max(array_column($hist, 'pontuacao'));
    $letra = 'ABCD';
    $pct = $a['total'] > 0 ? round($a['pontuacao'] / $a['total'] * 100) : 0;
?>
<div class="card-eh is-mint score-card">
  <div class="score-ring" style="--p: <?= (int)$pct ?>" role="img" aria-label="Nota: <?= (int)$a['pontuacao'] ?> de <?= (int)$a['total'] ?>"><span><?= $a['pontuacao'] ?><small>/<?= $a['total'] ?></small></span></div>
  <div>
    <h1 class="visually-hidden">Resultados</h1>
    <p class="score-meta"><?= $a['nome'] !== '' ? e($a['nome']) . ' · ' : '' ?><?= fmt_data($a['criado_em']) ?></p>
    <p class="score-msg"><?= e(mensagem_nota((int)$a['pontuacao'], (int)$a['total'])) ?></p>
    <div class="score-actions">
      <a class="btn-eh" href="prova.php?nova=1"><?= ico('repeat') ?> Refazer com novo sorteio</a>
      <a class="btn-eh is-outline" href="curso.php">Rever o curso</a>
    </div>
  </div>
</div>

<section class="section">
  <h2>Questão a questão</h2>
  <ul class="chips">
    <?php foreach ($rows as $k => $r): ?><li class="chip<?= $r['acertou'] ? '' : ' is-erro' ?>"><?= ico($r['acertou'] ? 'check' : 'x') ?><?= $k + 1 ?>: <?= $r['acertou'] ? 'certa' : 'errada' ?></li><?php endforeach; ?>
  </ul>
  <?php foreach ($cats as $nome => $c): ?>
    <div class="cat-row">
      <div class="cat-top"><span><?= e($nome) ?></span><span><?= $c['ok'] ?>/<?= $c['n'] ?></span></div>
      <progress max="<?= $c['n'] ?>" value="<?= $c['ok'] ?>" aria-label="<?= e($nome) ?>"></progress>
    </div>
  <?php endforeach; ?>
  <?php if ($rever): ?><p class="rever">Para melhorar, reveja: <?= implode('; ', $rever) ?>.</p><?php endif; ?>
</section>

<section class="section">
  <h2>Revisão</h2>
  <?php foreach ($rows as $k => $r): $ok = (bool)$r['acertou']; ?>
  <details class="<?= $ok ? 'rev-ok' : 'rev-erro' ?>"<?= $ok ? '' : ' open' ?>>
    <summary><span class="rev-sum"><?= ico($ok ? 'check' : 'x') ?><span><span class="visually-hidden"><?= $ok ? 'Acertou: ' : 'Errou: ' ?></span><?= $k + 1 ?>. <?= e($r['enunciado']) ?></span></span></summary>
    <div class="resp-box <?= $ok ? 'is-certa' : 'is-errada' ?>"><b>Sua resposta</b><?= e($alts[$r['id']][$r['resposta']]) ?></div>
    <?php if (!$ok): ?><div class="resp-box is-certa"><b>Resposta certa</b><?= e($alts[$r['id']][$r['correta']]) ?></div><?php endif; ?>
    <p><?= e($r['explicacao']) ?></p>
  </details>
  <?php endforeach; ?>
</section>

<section class="section">
  <h2>Histórico</h2>
  <ul class="historico">
    <?php foreach ($hist as $h): ?>
      <li<?= $h['id'] == $a['id'] ? ' class="is-atual"' : '' ?>>
        <a href="resultados.php?id=<?= (int)$h['id'] ?>">
          <span><?= fmt_data($h['criado_em']) ?></span>
          <span><?= $h['nome'] !== '' ? e($h['nome']) : 'Sem nome' ?></span>
          <?= $h['pontuacao'] == $melhor ? '<span class="melhor">Melhor nota</span>' : '' ?>
          <span class="nota"><?= $h['pontuacao'] ?>/<?= $h['total'] ?></span>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php if (isset($_GET['apagar'])): ?>
    <form class="d-flex flex-wrap align-items-center gap-3" method="post" action="resultados.php">
      <button class="btn-danger-eh" type="submit" name="acao" value="limpar">Toque de novo para apagar</button>
      <a href="resultados.php?id=<?= (int)$a['id'] ?>">Cancelar</a>
    </form>
  <?php else: ?>
    <p><a href="resultados.php?id=<?= (int)$a['id'] ?>&amp;apagar=1">Apagar histórico</a></p>
  <?php endif; ?>
</section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
