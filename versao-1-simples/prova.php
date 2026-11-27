<?php
/*
 * Prova.
 * - Ao abrir: sorteia 10 questões no banco e guarda os códigos (ids) na sessão.
 * - Ao enviar (POST): corrige aqui no servidor, comparando com o gabarito do banco,
 *   guarda o resultado na sessão e vai para resultado.php.
 */
session_start();
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ids = $_SESSION['prova'] ?? [];
    if (count($ids) !== 10) {       // não há prova em andamento
        header('Location: prova.php');
        exit;
    }

    $marcadas = (isset($_POST['resp']) && is_array($_POST['resp'])) ? $_POST['resp'] : [];
    $itens = [];
    $acertos = 0;

    foreach ($ids as $id) {
        $busca = $pdo->prepare('SELECT * FROM questoes WHERE id = ?');
        $busca->execute([$id]);
        $q = $busca->fetch();

        $marcou = $marcadas[$id] ?? '';
        $marcou = in_array($marcou, ['A', 'B', 'C', 'D'], true) ? $marcou : '';   // só A-D vale
        $acertou = ($marcou === $q['resposta_correta']);
        if ($acertou) {
            $acertos++;
        }
        $itens[] = ['q' => $q, 'marcou' => $marcou, 'acertou' => $acertou];
    }

    $_SESSION['resultado'] = ['acertos' => $acertos, 'itens' => $itens];
    unset($_SESSION['prova']);      // a prova acabou: não dá para corrigir de novo
    header('Location: resultado.php');
    exit;
}

// "Fazer outra prova" (link com ?nova=1): descarta a prova e o resultado anteriores
if (isset($_GET['nova'])) {
    unset($_SESSION['prova'], $_SESSION['resultado']);
}

// Abrir a prova: se ainda não existe uma na sessão, sorteia 10 questões
if (empty($_SESSION['prova'])) {
    $_SESSION['prova'] = $pdo->query('SELECT id FROM questoes ORDER BY RAND() LIMIT 10')->fetchAll(PDO::FETCH_COLUMN);
}
// Busca os textos (sem o gabarito) na ordem sorteada
$questoes = [];
foreach ($_SESSION['prova'] as $id) {
    $busca = $pdo->prepare('SELECT id, enunciado, alternativa_a, alternativa_b, alternativa_c, alternativa_d FROM questoes WHERE id = ?');
    $busca->execute([$id]);
    $questoes[] = $busca->fetch();
}

$titulo = 'Prova';
require 'topo.php';
?>
<div class="faixa"><div class="container conteudo"><h1>Prova</h1></div></div>

<div class="container conteudo py-4">
  <form method="post" action="prova.php">
    <?php foreach ($questoes as $n => $q): ?>
      <h2 class="h5 mt-4"><?= $n + 1 ?>. <?= e($q['enunciado']) ?></h2>
      <?php foreach (['A', 'B', 'C', 'D'] as $letra): ?>
        <label class="opcao">
          <input type="radio" class="form-check-input me-2" name="resp[<?= (int) $q['id'] ?>]" value="<?= $letra ?>">
          <?= $letra ?>) <?= e($q['alternativa_' . strtolower($letra)]) ?>
        </label>
      <?php endforeach; ?>
    <?php endforeach; ?>

    <button type="submit" class="btn btn-laranja btn-lg mt-3">Finalizar prova</button>
  </form>
</div>
</body></html>
