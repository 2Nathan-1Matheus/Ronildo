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
<h1>Resultados</h1>
<h2>Nenhuma prova feita ainda</h2>
<p>Depois de responder as <?= TOTAL_QUESTOES ?> questões você vê a nota, a revisão com explicações e o histórico das suas tentativas.</p>
<p><a href="prova.php">Fazer a prova</a> | <a href="curso.php">Estudar primeiro</a></p>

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
?>
<h1>Resultados</h1>
<p>Seu resultado · <?= $a['nome'] !== '' ? e($a['nome']) . ' · ' : '' ?><?= fmt_data($a['criado_em']) ?></p>
<h2><?= $a['pontuacao'] ?>/<?= $a['total'] ?></h2>
<p><?= e(mensagem_nota((int)$a['pontuacao'], (int)$a['total'])) ?></p>
<p><a href="prova.php?nova=1">Refazer com novo sorteio</a> | <a href="curso.php">Rever o curso</a></p>

<h2>Questão a questão</h2>
<p>
  <?php foreach ($rows as $k => $r): ?><?= $k + 1 ?>:<?= $r['acertou'] ? 'certa' : 'errada' ?><?= $k < count($rows) - 1 ? ' · ' : '' ?><?php endforeach; ?>
</p>
<ul>
  <?php foreach ($cats as $nome => $c): ?><li><?= e($nome) ?>: <?= $c['ok'] ?>/<?= $c['n'] ?></li><?php endforeach; ?>
</ul>
<?php if ($rever): ?><p>Para melhorar, reveja: <?= implode('; ', $rever) ?>.</p><?php endif; ?>

<h2>Revisão</h2>
<?php foreach ($rows as $k => $r): $ok = (bool)$r['acertou']; ?>
<details<?= $ok ? '' : ' open' ?>>
  <summary><b><?= $ok ? '[Acertou]' : '[Errou]' ?></b> <?= $k + 1 ?>. <?= e($r['enunciado']) ?></summary>
  <p><b>Sua resposta:</b> <?= e($alts[$r['id']][$r['resposta']]) ?></p>
  <?php if (!$ok): ?><p><b>Resposta certa:</b> <?= e($alts[$r['id']][$r['correta']]) ?></p><?php endif; ?>
  <p><?= e($r['explicacao']) ?></p>
</details>
<?php endforeach; ?>

<h2>Histórico</h2>
<ul>
  <?php foreach ($hist as $h): ?>
    <li>
      <?= $h['id'] == $a['id'] ? '<b>' : '' ?><a href="resultados.php?id=<?= (int)$h['id'] ?>"><?= fmt_data($h['criado_em']) ?></a>
      · <?= $h['nome'] !== '' ? e($h['nome']) : 'Sem nome' ?> · <?= $h['pontuacao'] ?>/<?= $h['total'] ?><?= $h['pontuacao'] == $melhor ? ' (melhor nota)' : '' ?><?= $h['id'] == $a['id'] ? '</b>' : '' ?>
    </li>
  <?php endforeach; ?>
</ul>
<?php if (isset($_GET['apagar'])): ?>
  <form method="post" action="resultados.php">
    <button type="submit" name="acao" value="limpar">Toque de novo para apagar</button>
    <a href="resultados.php?id=<?= (int)$a['id'] ?>">Cancelar</a>
  </form>
<?php else: ?>
  <p><a href="resultados.php?id=<?= (int)$a['id'] ?>&amp;apagar=1">Apagar histórico</a></p>
<?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
