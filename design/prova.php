<?php
require __DIR__ . '/includes/db.php';
$pagina = 'prova';
$vid = visitante();
$erro = null;

// "Refazer" vindo dos resultados: descarta qualquer prova em andamento
if (isset($_GET['nova'])) { unset($_SESSION['prova']); ir('prova.php'); }

/* ---------- acoes (formularios POST) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'comecar') {
        $nome = preg_replace('/^(.{0,40}).*$/su', '$1', trim($_POST['nome'] ?? ''));
        db()->prepare('UPDATE visitantes SET nome = ? WHERE id = ?')->execute([$nome, $vid]);
        // sorteia as questoes e embaralha a ordem das alternativas
        $ids = db()->query('SELECT id FROM questoes ORDER BY RAND() LIMIT ' . (int)TOTAL_QUESTOES)->fetchAll(PDO::FETCH_COLUMN);
        $itens = [];
        foreach ($ids as $id) {
            $ordem = [0, 1, 2, 3]; shuffle($ordem);
            $itens[] = ['q' => (int)$id, 'ordem' => $ordem, 'resp' => null];
        }
        $_SESSION['prova'] = ['nome' => $nome, 'i' => 0, 'itens' => $itens];
        ir('prova.php#prova-body');
    }

    if ($acao === 'abandonar') { unset($_SESSION['prova']); ir('prova.php'); }

    if (isset($_SESSION['prova']) && in_array($acao, ['ant', 'prox', 'fim'], true)) {
        $p =& $_SESSION['prova'];
        // ignora envio de uma pagina antiga (botao voltar do navegador)
        if ((int)($_POST['i'] ?? -1) !== $p['i']) ir('prova.php#prova-body');

        if (isset($_POST['op']) && in_array((int)$_POST['op'], [0, 1, 2, 3], true)) {
            $p['itens'][$p['i']]['resp'] = (int)$_POST['op'];
        }

        if ($acao === 'ant') {
            if ($p['i'] > 0) $p['i']--;
            ir('prova.php#prova-body');
        }
        if ($p['itens'][$p['i']]['resp'] === null) {
            $erro = 'Escolha uma alternativa para continuar.';
        } elseif ($acao === 'prox') {
            if ($p['i'] < count($p['itens']) - 1) $p['i']++;
            ir('prova.php#prova-body');
        } else { // fim
            foreach ($p['itens'] as $k => $it) {
                if ($it['resp'] === null) { $p['i'] = $k; $erro = 'Responda todas as questões antes de finalizar.'; break; }
            }
            if ($erro === null) {
                $pdo = db();
                $ids = array_column($p['itens'], 'q');
                $in  = implode(',', array_fill(0, count($ids), '?'));
                $st  = $pdo->prepare("SELECT id, correta FROM questoes WHERE id IN ($in)");
                $st->execute($ids);
                $corretas = $st->fetchAll(PDO::FETCH_KEY_PAIR);

                $pdo->beginTransaction();
                $score = 0; $linhas = [];
                foreach ($p['itens'] as $ordem => $it) {
                    $ok = ($it['resp'] === (int)$corretas[$it['q']]) ? 1 : 0;
                    $score += $ok;
                    $linhas[] = [$ordem, $it['q'], $it['resp'], $ok];
                }
                $pdo->prepare('INSERT INTO tentativas (visitante_id, nome, pontuacao, total, criado_em) VALUES (?,?,?,?,?)')
                    ->execute([$vid, $p['nome'], $score, count($linhas), agora()]);
                $tid = (int)$pdo->lastInsertId();
                $ins = $pdo->prepare('INSERT INTO tentativa_itens (tentativa_id, ordem, questao_id, resposta, acertou) VALUES (?,?,?,?,?)');
                foreach ($linhas as $l) $ins->execute([$tid, ...$l]);
                // guarda so as ultimas MAX_HISTORICO provas
                $pdo->prepare('DELETE FROM tentativas WHERE visitante_id = ? AND id NOT IN
                    (SELECT id FROM (SELECT id FROM tentativas WHERE visitante_id = ? ORDER BY id DESC LIMIT ' . (int)MAX_HISTORICO . ') t)')
                    ->execute([$vid, $vid]);
                $pdo->commit();

                unset($_SESSION['prova']);
                ir('resultados.php?id=' . $tid);
            }
        }
    }
}

/* ---------- dados para a tela ---------- */
$prova = $_SESSION['prova'] ?? null;
if ($prova) {
    $it = $prova['itens'][$prova['i']];
    $st = db()->prepare('SELECT categoria, enunciado FROM questoes WHERE id = ?');
    $st->execute([$it['q']]);
    $q = $st->fetch();
    $st = db()->prepare('SELECT posicao, texto FROM alternativas WHERE questao_id = ?');
    $st->execute([$it['q']]);
    $alts = $st->fetchAll(PDO::FETCH_KEY_PAIR);
    $nome = '';
} else {
    $nome = db()->query('SELECT nome FROM visitantes WHERE id = ' . db()->quote($vid))->fetchColumn() ?: '';
    $total_banco = (int)db()->query('SELECT COUNT(*) FROM questoes')->fetchColumn();
}

require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <h1>Prova</h1>
</div>
<div id="prova-body">

<?php if (!$prova): ?>
<div class="prova-intro">
  <div class="card-eh">
    <h2>Antes de começar</h2>
    <ul class="regras">
      <li><?= ico('shuffle') ?><span><b>Sorteio:</b> <?= TOTAL_QUESTOES ?> questões escolhidas ao acaso entre as <?= $total_banco ?> do banco. Cada prova é diferente.</span></li>
      <li><?= ico('check') ?><span><b>Respostas:</b> 4 alternativas, uma correta. A ordem das alternativas também muda.</span></li>
      <li><?= ico('clock') ?><span><b>Ritmo:</b> Sem limite de tempo. Dá para voltar e trocar uma resposta antes de finalizar.</span></li>
      <li><?= ico('chart') ?><span><b>Nota:</b> No final você vê o placar e a revisão, com a explicação de cada questão.</span></li>
    </ul>
  </div>
  <form class="card-eh is-mint" method="post" action="prova.php">
    <label class="field-label" for="nome">Seu nome (opcional)</label>
    <input id="nome" name="nome" type="text" maxlength="40" autocomplete="name" value="<?= e($nome) ?>">
    <p class="mt-3 mb-0"><button type="submit" name="acao" value="comecar">Começar prova <?= ico('arrow') ?></button></p>
  </form>
</div>

<?php else:
    $total = count($prova['itens']);
    $ultima = $prova['i'] === $total - 1;
    $letras = 'ABCD';
?>
<div class="card-eh">
  <div class="prova-topo">
    <span class="prova-count">Questão <?= $prova['i'] + 1 ?> de <?= $total ?></span>
    <span class="prova-cat"><?= e($q['categoria']) ?></span>
  </div>
  <progress max="<?= $total ?>" value="<?= $prova['i'] + 1 ?>" aria-label="Progresso da prova"></progress>

  <form method="post" action="prova.php">
    <input type="hidden" name="i" value="<?= $prova['i'] ?>">
    <fieldset class="questao">
      <legend><?= e($q['enunciado']) ?></legend>
      <?php foreach ($it['ordem'] as $k => $oi): ?>
        <label class="opcao"><input type="radio" name="op" value="<?= $oi ?>"<?= $it['resp'] === $oi ? ' checked' : '' ?>><span class="opcao-letra"><?= $letras[$k] ?></span><span><?= e($alts[$oi]) ?></span></label>
      <?php endforeach; ?>
    </fieldset>
    <?php if ($erro): ?><p class="alert-eh" role="alert"><?= ico('alert') ?><?= e($erro) ?></p><?php endif; ?>
    <div class="prova-nav">
      <button class="btn-ghost" type="submit" name="acao" value="ant"<?= $prova['i'] === 0 ? ' disabled' : '' ?>>Anterior</button>
      <button type="submit" name="acao" value="<?= $ultima ? 'fim' : 'prox' ?>"><?= $ultima ? 'Finalizar' : 'Próxima' ?> <?= ico($ultima ? 'check' : 'arrow') ?></button>
    </div>
  </form>
</div>

<div class="prova-abandonar">
<?php if (isset($_GET['abandonar'])): ?>
  <form method="post" action="prova.php">
    <button class="btn-danger-eh" type="submit" name="acao" value="abandonar">Toque de novo para abandonar</button>
    <a href="prova.php#prova-body">Cancelar</a>
  </form>
<?php else: ?>
  <a href="prova.php?abandonar=1#prova-body">Abandonar prova</a>
<?php endif; ?>
</div>
<?php endif; ?>

</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
