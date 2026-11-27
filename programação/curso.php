<?php
require __DIR__ . '/includes/db.php';
$pagina = 'curso';
$vid = visitante();
const TOTAL_MODULOS = 5;

// Marcar / desmarcar modulo como concluido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'mod') {
    $m = (int)($_POST['modulo'] ?? 0);
    if ($m >= 1 && $m <= TOTAL_MODULOS) {
        $del = db()->prepare('DELETE FROM modulos_concluidos WHERE visitante_id = ? AND modulo = ?');
        $del->execute([$vid, $m]);
        if ($del->rowCount() === 0) {
            db()->prepare('INSERT INTO modulos_concluidos (visitante_id, modulo) VALUES (?, ?)')->execute([$vid, $m]);
        }
    }
    ir("curso.php?m=$m#mod-$m");
}

$st = db()->prepare('SELECT modulo FROM modulos_concluidos WHERE visitante_id = ?');
$st->execute([$vid]);
$concluidos = array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
$n = count($concluidos);
$aberto = isset($_GET['m']) ? (int)$_GET['m'] : 1;   // modulo aberto (o 1 por padrao)

/** Abre um modulo (details). Use junto com modulo_fim(). */
function modulo_ini(int $num, string $titulo, string $sub): void {
    global $concluidos, $aberto;
    $feito = in_array($num, $concluidos, true);
    ?>
<details id="mod-<?= $num ?>"<?= $aberto === $num ? ' open' : '' ?>>
  <summary><b><?= $num ?>. <?= e($titulo) ?></b> (<?= e($sub) ?>)<?= $feito ? ' ✔ concluído' : '' ?></summary>
    <?php
}
function modulo_fim(int $num): void {
    global $concluidos;
    $feito = in_array($num, $concluidos, true);
    ?>
  <form method="post" action="curso.php">
    <input type="hidden" name="modulo" value="<?= $num ?>">
    <button type="submit" name="acao" value="mod"><?= $feito ? 'Desmarcar como concluído' : 'Marcar como concluído' ?></button>
  </form>
</details>
<hr>
    <?php
}

require __DIR__ . '/includes/header.php';
?>
<h1>Curso: cinco módulos para entender o movimento</h1>
<p><?= $n ?> de <?= TOTAL_MODULOS ?> módulos concluídos <progress max="<?= TOTAL_MODULOS ?>" value="<?= $n ?>"></progress></p>
<hr>

<?php modulo_ini(1, 'O que é sedentarismo', 'Conceitos básicos'); ?>
          <p>Sedentarismo é a falta ou a quantidade muito baixa de atividade física regular. Não se resume a "não ir à academia": passar o dia sentado, usar sempre o carro e ficar horas diante de telas também contam.</p>
          <dl>
            <div><dt>Atividade física</dt><dd>Qualquer movimento do corpo que gasta energia: andar até a escola, subir escadas, brincar.</dd></div>
            <div><dt>Exercício</dt><dd>Atividade planejada e repetida com um objetivo, como treinar três vezes por semana.</dd></div>
            <div><dt>Esporte</dt><dd>Atividade com regras e objetivos, em geral com jogo ou competição: futebol, vôlei, natação.</dd></div>
          </dl>
          <p>Treinar 30 minutos e passar o resto do dia sentado ainda deixa muito tempo parado. Os dois hábitos pesam.</p>
      <?php modulo_fim(1); ?>

      <?php modulo_ini(2, 'O corpo em movimento', 'Benefícios físicos'); ?>
          <p>O corpo foi feito para se mover. Quando ele recebe movimento com regularidade, quase todos os sistemas respondem.</p>
          <ul>
            <li><b>Coração e circulação.</b> O coração bombeia mais sangue a cada batida e a pressão arterial fica mais controlada.</li>
            <li><b>Músculos e ossos.</b> Esportes de força e de impacto, como corrida e basquete, mantêm a massa muscular e a densidade dos ossos.</li>
            <li><b>Peso e açúcar no sangue.</b> O gasto de energia ajuda a controlar o peso, e os músculos usam melhor a glicose.</li>
            <li><b>Sono e disposição.</b> Pessoas ativas costumam dormir melhor e ter mais energia durante o dia.</li>
          </ul>
      <?php modulo_fim(2); ?>

      <?php modulo_ini(3, 'Mente e convivência', 'Benefícios mentais e sociais'); ?>
          <p>Durante o exercício o corpo libera endorfina, substância ligada à sensação de bem-estar. É por isso que muita gente termina um jogo cansada e de bom humor.</p>
          <ul>
            <li><b>Menos estresse e ansiedade.</b> O movimento regular ajuda a aliviar a tensão e melhora o humor.</li>
            <li><b>Mais concentração.</b> Estudantes ativos costumam ter mais disposição para aprender.</li>
            <li><b>Cooperação.</b> Em esportes coletivos, como vôlei e futebol, ninguém ganha sozinho: é preciso combinar jogadas e ouvir os colegas.</li>
            <li><b>Valores.</b> Disciplina para treinar, respeito às regras e ao adversário, e maturidade para lidar com vitória e derrota.</li>
          </ul>
          <p>Foi o que o nosso grupo percebeu na prática: mais disposição e um convívio melhor entre os colegas.</p>
      <?php modulo_fim(3); ?>

      <?php modulo_ini(4, 'Doenças do sedentarismo', 'O que está em risco'); ?>
          <p>A inatividade física é um dos principais fatores de risco para doenças crônicas. Fator de risco não é sentença: o risco cai quando a pessoa passa a se mover.</p>
          <div>
            <table>
              <thead><tr><th>Problema</th><th>Como o movimento ajuda</th></tr></thead>
              <tbody>
                <tr><td>Obesidade</td><td>Gasta energia e preserva a massa muscular.</td></tr>
                <tr><td>Diabetes tipo 2</td><td>Os músculos usam melhor a glicose do sangue.</td></tr>
                <tr><td>Hipertensão</td><td>Fortalece o coração e ajuda a controlar a pressão.</td></tr>
                <tr><td>Doenças do coração</td><td>Melhora a circulação e o colesterol.</td></tr>
                <tr><td>Osteoporose</td><td>Esforço e impacto estimulam os ossos.</td></tr>
                <tr><td>Dor lombar e postura</td><td>Fortalece a musculatura que sustenta a coluna.</td></tr>
                <tr><td>Ansiedade e depressão</td><td>Ajuda a aliviar sintomas, junto com o tratamento quando ele é necessário.</td></tr>
              </tbody>
            </table>
          </div>
      <?php modulo_fim(4); ?>

      <?php modulo_ini(5, 'Como começar', 'Quanto, quando e com segurança'); ?>
          <p>A OMS recomenda quantidades diferentes para cada fase da vida.</p>
          <div>
            <table>
              <thead><tr><th>Público</th><th>Recomendação</th></tr></thead>
              <tbody>
                <tr><td>5 a 17 anos</td><td>Em média 60 minutos por dia de atividade moderada a vigorosa.</td></tr>
                <tr><td>18 a 64 anos</td><td>De 150 a 300 minutos por semana de atividade moderada.</td></tr>
                <tr><td>65 anos ou mais</td><td>Mesma meta dos adultos, com exercícios de equilíbrio e força em 3 dias da semana ou mais.</td></tr>
              </tbody>
            </table>
          </div>
          <ul>
            <li><b>Comece aos poucos.</b> Aumente tempo e intensidade de forma gradual.</li>
            <li><b>Aqueça e se hidrate.</b> O aquecimento prepara músculos e articulações; a água repõe o que se perde no suor.</li>
            <li><b>Teste da fala.</b> Na intensidade moderada você ainda consegue conversar, mas não cantar.</li>
            <li><b>Procure orientação.</b> Quem está parado há muito tempo ou tem algum problema de saúde deve falar com um profissional de saúde ou de Educação Física.</li>
            <li><b>Escolha algo que goste.</b> Caminhada, corrida, futebol, vôlei, basquete, natação, ciclismo ou dança. O melhor esporte é o que você consegue manter.</li>
          </ul>
      <?php modulo_fim(5); ?>

<h2>Pronto para testar?</h2>
<p>A prova sorteia 10 questões entre as 30 do banco. Dá para refazer quantas vezes quiser.</p>
<p><a href="prova.php">Fazer a prova</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
