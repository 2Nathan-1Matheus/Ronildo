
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
$aberto = isset($_GET['m']) ? (int)$_GET['m'] : 1;

/** Abre um modulo (details). Use junto com modulo_fim(). */
function modulo_ini(int $num, string $titulo, string $sub): void {
    global $concluidos, $aberto;

    $feito = in_array($num, $concluidos, true);
    ?>
    <details class="modulo<?= $feito ? ' modulo-feito' : '' ?>" id="mod-<?= $num ?>"<?= $aberto === $num ? ' open' : '' ?>>
        <summary>
            <span class="modulo-sum">
                <span class="modulo-num"><?= $feito ? ico('check') : $num ?></span>
                <span>
                    <span class="modulo-titulo"><?= e($titulo) ?></span>
                    <span class="modulo-sub"><?= e($sub) ?></span>
                </span>
                <?php if ($feito): ?><span class="modulo-flag">Concluído</span><?php endif; ?>
                <span class="modulo-chev"><?= ico('chevron') ?></span>
            </span>
        </summary>
    <?php
}

function modulo_fim(int $num): void {
    global $concluidos;

    $feito = in_array($num, $concluidos, true);
    ?>
        <form method="post" action="curso.php">
            <input type="hidden" name="modulo" value="<?= $num ?>">
            <button type="submit" name="acao" value="mod"<?= $feito ? ' class="btn-ghost"' : '' ?>>
                <?= $feito ? 'Desmarcar como concluído' : 'Marcar como concluído' ?>
            </button>
        </form>
    </details>
    <?php
}

require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
    <h1>Curso: cinco módulos para entender o movimento</h1>
    <p>Leia no seu ritmo, assista aos vídeos e marque cada módulo como concluído.</p>
</div>

<div class="card-eh progress-card">
    <span class="progress-text"><?= $n ?> de <?= TOTAL_MODULOS ?> módulos concluídos</span>
    <progress max="<?= TOTAL_MODULOS ?>" value="<?= $n ?>" aria-label="Progresso no curso"></progress>
</div>

<section class="videos-section">
    <h2>Vídeos explicativos</h2>

    <p>
        Assista aos vídeos abaixo para complementar os conteúdos
        apresentados nos módulos e entender melhor os efeitos
        do sedentarismo e a importância da atividade física.
    </p>

    <div class="videos-grid">

        <div class="video-item">
            <h3>Sedentarismo: o pai de todos os males</h3>

            <div class="video-container">
                <iframe
                    src="https://www.youtube-nocookie.com/embed/Hvte3XpPceQ"
                    title="Sedentarismo: o pai de todos os males - Drauzio Varella"
                    loading="lazy"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>
            </div>

            <p>
                O vídeo explica os riscos associados ao sedentarismo
                e mostra por que a falta de movimento pode prejudicar
                a saúde ao longo do tempo.
            </p>
        </div>

        <div class="video-item">
            <h3>Primeiros passos para sair do sedentarismo</h3>

            <div class="video-container">
                <iframe
                    src="https://www.youtube-nocookie.com/embed/MG_dUsNJ6cg"
                    title="Primeiros passos para sair do sedentarismo - Doutor Ajuda"
                    loading="lazy"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>
            </div>

            <p>
                O conteúdo apresenta orientações para começar a praticar
                atividades físicas e desenvolver hábitos mais ativos
                no cotidiano.
            </p>
        </div>

    </div>
</section>

<h2>Módulos</h2>

<?php modulo_ini(1, 'O que é sedentarismo', 'Conceitos básicos'); ?>

    <p>
        Sedentarismo é a falta ou a quantidade muito baixa de atividade
        física regular. Não se resume a não ir à academia: passar o dia
        sentado, usar sempre o carro e ficar horas diante de telas
        também contribuem para um comportamento sedentário.
    </p>

    <h3>Conceitos importantes</h3>

    <dl>
        <div>
            <dt>Atividade física</dt>
            <dd>
                Qualquer movimento do corpo produzido pelos músculos
                que exige gasto de energia, como andar até a escola,
                subir escadas, brincar ou passear com o cachorro.
            </dd>
        </div>

        <div>
            <dt>Exercício físico</dt>
            <dd>
                É uma modalidade de atividade física planejada,
                estruturada e repetitiva, realizada com o objetivo
                de melhorar ou manter o condicionamento físico.
            </dd>
        </div>

        <div>
            <dt>Esporte</dt>
            <dd>
                Atividade física que geralmente envolve regras,
                objetivos e habilidades específicas, podendo ser
                praticada individualmente ou em equipe, como futebol,
                vôlei, basquete e natação.
            </dd>
        </div>

        <div>
            <dt>Comportamento sedentário</dt>
            <dd>
                É o comportamento realizado enquanto a pessoa está
                acordada, sentada, reclinada ou deitada, com baixo
                gasto de energia, como assistir televisão ou utilizar
                o computador por longos períodos.
            </dd>
        </div>
    </dl>

    <h3>Principais causas do sedentarismo</h3>

    <ul>
        <li>Uso excessivo de celulares, computadores e televisão.</li>
        <li>Falta de tempo ou de oportunidades para praticar atividades físicas.</li>
        <li>Utilização frequente de meios de transporte em trajetos curtos.</li>
        <li>Falta de incentivo ou interesse pela prática esportiva.</li>
        <li>Rotinas que envolvem muitas horas sentado, seja estudando ou trabalhando.</li>
    </ul>

    <h3>Por que isso é importante?</h3>

    <p>
        A falta de movimento durante longos períodos pode prejudicar
        o funcionamento do organismo. Mesmo quem pratica exercícios
        regularmente deve procurar interromper períodos prolongados
        sentado, levantando-se e movimentando-se ao longo do dia.
    </p>

    <p>
        Portanto, praticar exercícios e reduzir o tempo de inatividade
        são atitudes complementares para uma vida mais saudável.
    </p>

<?php modulo_fim(1); ?>


<?php modulo_ini(2, 'O corpo em movimento', 'Benefícios físicos'); ?>

    <p>
        O corpo humano possui diversos sistemas que trabalham em
        conjunto. Quando recebemos estímulos por meio de atividades
        físicas regulares, esses sistemas desenvolvem adaptações
        que contribuem para o funcionamento do organismo.
    </p>

    <h3>Benefícios para o organismo</h3>

    <ul>
        <li>
            <b>Coração e circulação.</b>
            A prática regular fortalece o sistema cardiovascular,
            melhora a circulação sanguínea e contribui para o
            controle da pressão arterial.
        </li>

        <li>
            <b>Músculos e ossos.</b>
            Os exercícios de força ajudam no desenvolvimento e na
            manutenção muscular. Atividades com sustentação do peso
            corporal também contribuem para a saúde óssea.
        </li>

        <li>
            <b>Metabolismo.</b>
            A atividade física melhora a utilização da glicose
            pelos músculos e contribui para o funcionamento
            metabólico do organismo.
        </li>

        <li>
            <b>Sistema respiratório.</b>
            As atividades aeróbicas melhoram o condicionamento
            cardiorrespiratório e a capacidade de realizar esforços.
        </li>

        <li>
            <b>Sono e disposição.</b>
            A movimentação regular pode melhorar a qualidade
            do sono e contribuir para uma rotina com mais disposição.
        </li>

        <li>
            <b>Coordenação motora e equilíbrio.</b>
            Diferentes modalidades desenvolvem a capacidade de
            controlar movimentos, manter a estabilidade e
            coordenar diferentes partes do corpo.
        </li>
    </ul>

    <h3>Tipos de atividade física</h3>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Características</th>
                    <th>Exemplos</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Aeróbica</td>
                    <td>
                        Trabalha principalmente a resistência
                        cardiovascular e respiratória.
                    </td>
                    <td>Caminhada, corrida, ciclismo e natação.</td>
                </tr>

                <tr>
                    <td>Força</td>
                    <td>
                        Desenvolve a capacidade dos músculos
                        de produzir força.
                    </td>
                    <td>Exercícios com resistência e musculação.</td>
                </tr>

                <tr>
                    <td>Flexibilidade</td>
                    <td>
                        Trabalha a amplitude dos movimentos
                        das articulações.
                    </td>
                    <td>Alongamentos e determinadas práticas corporais.</td>
                </tr>

                <tr>
                    <td>Equilíbrio</td>
                    <td>
                        Desenvolve a estabilidade e o controle
                        da postura corporal.
                    </td>
                    <td>Exercícios de equilíbrio e algumas modalidades de dança.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <p>
        Cada modalidade possui características diferentes.
        A combinação de atividades variadas permite trabalhar
        diferentes capacidades físicas.
    </p>

<?php modulo_fim(2); ?>


<?php modulo_ini(3, 'Mente e convivência', 'Benefícios mentais e sociais'); ?>

    <p>
        A atividade física não beneficia apenas o corpo.
        Ela também está relacionada ao bem-estar psicológico,
        à convivência social e ao desenvolvimento de habilidades
        importantes para o cotidiano.
    </p>

    <h3>Benefícios psicológicos</h3>

    <ul>
        <li>
            <b>Bem-estar emocional.</b>
            A prática de exercícios pode contribuir para melhorar
            o humor e proporcionar uma sensação de satisfação.
        </li>

        <li>
            <b>Controle do estresse.</b>
            O movimento pode ajudar a aliviar tensões e proporcionar
            momentos de descanso mental em relação às atividades
            do cotidiano.
        </li>

        <li>
            <b>Concentração e memória.</b>
            A atividade física está associada a benefícios para
            funções cognitivas, incluindo atenção e memória.
        </li>

        <li>
            <b>Qualidade do sono.</b>
            Uma rotina ativa pode favorecer o descanso e contribuir
            para uma melhor organização dos horários de sono.
        </li>
    </ul>

    <h3>Benefícios sociais</h3>

    <ul>
        <li>
            <b>Cooperação.</b>
            Nos esportes coletivos, os participantes precisam
            trabalhar juntos para alcançar objetivos.
        </li>

        <li>
            <b>Comunicação.</b>
            A convivência durante jogos e atividades desenvolve
            a capacidade de dialogar e compartilhar informações.
        </li>

        <li>
            <b>Respeito.</b>
            Seguir regras, respeitar adversários e reconhecer
            diferentes habilidades são aspectos importantes
            da prática esportiva.
        </li>

        <li>
            <b>Disciplina.</b>
            A participação regular em atividades desenvolve
            organização, responsabilidade e comprometimento.
        </li>

        <li>
            <b>Inclusão.</b>
            As atividades físicas podem aproximar pessoas
            diferentes e proporcionar oportunidades de
            participação e integração.
        </li>
    </ul>

    <h3>A importância do esporte na escola</h3>

    <p>
        Na escola, a Educação Física oferece oportunidades para
        conhecer diferentes modalidades, desenvolver capacidades
        motoras e aprender a conviver em grupo.
    </p>

    <p>
        Além dos benefícios físicos, as atividades coletivas
        ajudam a desenvolver valores como solidariedade,
        respeito, cooperação e responsabilidade.
    </p>

    <p>
        Dessa forma, o movimento também contribui para a formação
        pessoal e social dos estudantes.
    </p>

<?php modulo_fim(3); ?>


<?php modulo_ini(4, 'Doenças do sedentarismo', 'O que está em risco'); ?>

    <p>
        A inatividade física é um importante fator de risco
        para o desenvolvimento de doenças crônicas.
        Isso significa que permanecer muito tempo sem se movimentar
        pode aumentar a probabilidade de determinados problemas
        de saúde, especialmente quando esse comportamento
        permanece ao longo dos anos.
    </p>

    <h3>Principais problemas associados</h3>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Problema</th>
                    <th>Relação com o sedentarismo</th>
                    <th>Como o movimento ajuda</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Obesidade</td>
                    <td>
                        A inatividade pode contribuir para um
                        desequilíbrio entre o gasto e o consumo
                        de energia.
                    </td>
                    <td>
                        A atividade física contribui para o
                        metabolismo e a saúde corporal.
                    </td>
                </tr>

                <tr>
                    <td>Diabetes tipo 2</td>
                    <td>
                        A falta de movimento pode favorecer
                        a resistência à insulina.
                    </td>
                    <td>
                        Os músculos passam a utilizar melhor
                        a glicose disponível no sangue.
                    </td>
                </tr>

                <tr>
                    <td>Hipertensão</td>
                    <td>
                        A inatividade está associada a maior
                        risco de alterações na pressão arterial.
                    </td>
                    <td>
                        O exercício regular contribui para
                        o controle da pressão.
                    </td>
                </tr>

                <tr>
                    <td>Doenças cardiovasculares</td>
                    <td>
                        A ausência de atividade física aumenta
                        fatores de risco cardiovasculares.
                    </td>
                    <td>
                        Melhora o condicionamento do coração
                        e a circulação.
                    </td>
                </tr>

                <tr>
                    <td>Osteoporose</td>
                    <td>
                        A falta de estímulos físicos pode
                        prejudicar a manutenção da saúde óssea.
                    </td>
                    <td>
                        Atividades adequadas ajudam a estimular
                        e preservar os ossos.
                    </td>
                </tr>

                <tr>
                    <td>Dores musculares e lombares</td>
                    <td>
                        A inatividade pode contribuir para
                        fraqueza muscular e desconfortos.
                    </td>
                    <td>
                        O fortalecimento muscular ajuda
                        na sustentação e mobilidade corporal.
                    </td>
                </tr>

                <tr>
                    <td>Problemas de saúde mental</td>
                    <td>
                        A inatividade está associada a maior
                        risco de sintomas de ansiedade e depressão.
                    </td>
                    <td>
                        O movimento pode contribuir para
                        o bem-estar psicológico.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <h3>Prevenção</h3>

    <p>
        A prevenção começa com mudanças na rotina.
        Interromper períodos prolongados sentado, praticar
        atividades físicas regularmente e manter hábitos
        saudáveis são medidas importantes.
    </p>

    <p>
        É importante lembrar que os fatores de risco não
        representam uma certeza de desenvolvimento de doenças.
        A saúde depende de diversos elementos, incluindo
        genética, ambiente, alimentação, sono e estilo de vida.
    </p>

<?php modulo_fim(4); ?>


<?php modulo_ini(5, 'Como começar', 'Quanto, quando e com segurança'); ?>

    <p>
        Desenvolver uma rotina ativa não exige necessariamente
        frequentar uma academia. Existem diversas maneiras
        de incluir movimento no cotidiano, desde caminhadas
        até esportes e atividades recreativas.
    </p>

    <h3>Recomendações de atividade física</h3>

    <p>
        A Organização Mundial da Saúde apresenta recomendações
        diferentes de acordo com a faixa etária.
    </p>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Público</th>
                    <th>Recomendação geral</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>5 a 17 anos</td>
                    <td>
                        Média de 60 minutos por dia de atividades
                        físicas moderadas a vigorosas ao longo
                        da semana. Atividades vigorosas e que
                        fortaleçam músculos e ossos devem estar
                        presentes em pelo menos 3 dias da semana.
                    </td>
                </tr>

                <tr>
                    <td>18 a 64 anos</td>
                    <td>
                        De 150 a 300 minutos semanais de atividade
                        aeróbica moderada, ou quantidade equivalente
                        de atividade vigorosa.
                    </td>
                </tr>

                <tr>
                    <td>65 anos ou mais</td>
                    <td>
                        Seguir as recomendações dos adultos,
                        acrescentando atividades de equilíbrio
                        e fortalecimento muscular, conforme
                        as condições individuais.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <h3>Como desenvolver uma rotina ativa</h3>

    <ul>
        <li>
            <b>Comece aos poucos.</b>
            Aumente o tempo e a intensidade das atividades
            gradualmente, respeitando suas condições físicas.
        </li>

        <li>
            <b>Escolha atividades interessantes.</b>
            Caminhada, corrida, futebol, vôlei, basquete,
            ciclismo, dança e natação são algumas possibilidades.
        </li>

        <li>
            <b>Evite longos períodos parado.</b>
            Faça pequenas pausas durante os estudos e outras
            atividades que exigem permanecer sentado.
        </li>

        <li>
            <b>Mantenha a hidratação.</b>
            Beber água regularmente é importante para o
            funcionamento do organismo, principalmente
            durante atividades físicas.
        </li>

        <li>
            <b>Respeite os limites do corpo.</b>
            A intensidade deve ser adequada às condições
            individuais, sem forçar movimentos ou ignorar
            desconfortos.
        </li>

        <li>
            <b>Valorize o descanso.</b>
            Sono adequado e recuperação fazem parte
            de uma rotina saudável.
        </li>

        <li>
            <b>Procure orientação.</b>
            Profissionais de Educação Física e saúde podem
            ajudar a escolher atividades adequadas e seguras.
        </li>
    </ul>

    <h3>Intensidade das atividades</h3>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Intensidade</th>
                    <th>Características</th>
                    <th>Exemplos</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Leve</td>
                    <td>
                        Não exige muito esforço e permite
                        conversar tranquilamente.
                    </td>
                    <td>Caminhada tranquila e tarefas domésticas leves.</td>
                </tr>

                <tr>
                    <td>Moderada</td>
                    <td>
                        A respiração fica mais rápida, mas
                        ainda é possível conversar.
                    </td>
                    <td>Caminhada acelerada e ciclismo recreativo.</td>
                </tr>

                <tr>
                    <td>Vigorosa</td>
                    <td>
                        Exige maior esforço e dificulta
                        manter uma conversa contínua.
                    </td>
                    <td>Corrida e esportes de maior intensidade.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <h3>O que aprendemos?</h3>

    <p>
        Combater o sedentarismo é uma atitude que envolve
        pequenas mudanças diárias. Não é necessário realizar
        atividades extremamente intensas para obter benefícios:
        a regularidade e a escolha de práticas adequadas
        são fundamentais.
    </p>

    <p>
        O mais importante é compreender que o movimento
        faz parte de uma vida saudável e deve estar presente
        em diferentes momentos do cotidiano.
    </p>

<?php modulo_fim(5); ?>


<section class="card-eh is-mint cta-final">
    <h2>Pronto para testar?</h2>
    <p>Agora que você concluiu os conteúdos, pode testar seus conhecimentos sobre sedentarismo e atividade física.</p>
    <p>A prova sorteia 10 questões entre as 30 do banco. É possível refazê-la quantas vezes quiser.</p>
    <a class="btn-eh" href="prova.php">Fazer a prova <?= ico('arrow') ?></a>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
