-- =====================================================================
-- database/database.sql
-- Banco de dados do simulado "Esporte & Vida".
--
-- COMO IMPORTAR
--   Pelo phpMyAdmin: aba "Importar" > escolha este arquivo > Executar
--
-- ATENÇÃO: este arquivo APAGA a tabela `questoes` e a recria do zero.
-- Se a equipe já cadastrou questões novas, faça um backup antes de importar.
--
-- COMO CADASTRAR UMA QUESTÃO NOVA (veja o exemplo no fim do arquivo e no README)
-- =====================================================================

-- Garante que os acentos sejam gravados corretamente, qualquer que seja
-- a configuração do cliente MySQL (sem isso o terminal pode gravar "ção" como "Ã§Ã£o").
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS simulado_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE simulado_db;

DROP TABLE IF EXISTS questoes;

-- Tabela das questões.
-- resposta_correta guarda a LETRA certa ('A', 'B', 'C' ou 'D'). É a única
-- fonte do gabarito: o PHP busca esse valor aqui na hora de corrigir.
CREATE TABLE questoes (
  id               INT          NOT NULL AUTO_INCREMENT,
  enunciado        TEXT         NOT NULL,
  alternativa_a    VARCHAR(255) NOT NULL,
  alternativa_b    VARCHAR(255) NOT NULL,
  alternativa_c    VARCHAR(255) NOT NULL,
  alternativa_d    VARCHAR(255) NOT NULL,
  resposta_correta CHAR(1)      NOT NULL,
  explicacao       TEXT         NULL,
  PRIMARY KEY (id),
  CONSTRAINT chk_resposta_correta CHECK (resposta_correta IN ('A', 'B', 'C', 'D'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- As 30 questões iniciais (conteúdo da página curso.php).
INSERT INTO questoes
  (id, enunciado, alternativa_a, alternativa_b, alternativa_c, alternativa_d, resposta_correta, explicacao)
VALUES
(1, 'Segundo a Organização Mundial da Saúde, qual é o mínimo de atividade física moderada por semana para adultos?',
   '30 minutos', '150 minutos', '75 minutos', '600 minutos',
   'B',
   'A OMS recomenda de 150 a 300 minutos de atividade moderada por semana para adultos. Menos que 150 já é considerado insuficiente.'),
(2, 'Quanto tempo por dia de atividade moderada a vigorosa a OMS recomenda, em média, para crianças e adolescentes de 5 a 17 anos?',
   '15 minutos', '60 minutos', '120 minutos', '3 horas',
   'B',
   'Em média 60 minutos por dia, incluindo atividades que fortaleçam músculos e ossos pelo menos três vezes por semana.'),
(3, 'O que significa sedentarismo?',
   'Falta ou quantidade muito baixa de atividade física regular', 'Treinar todos os dias sem descanso', 'Dormir mais de oito horas por noite', 'Seguir uma dieta com poucas calorias',
   'A',
   'Sedentarismo é a ausência ou o nível muito baixo de atividade física regular, somado a muito tempo sentado ou deitado.'),
(4, 'Qual destes hábitos mais contribui para o sedentarismo na vida moderna?',
   'Passar horas sentado diante de telas', 'Caminhar até a escola', 'Brincar na rua', 'Subir escadas',
   'A',
   'Horas seguidas sentado, diante de celular, computador ou TV, reduzem o gasto de energia ao longo do dia.'),
(5, 'Qual doença está diretamente associada à falta de atividade física?',
   'Sarampo', 'Catapora', 'Caxumba', 'Diabetes tipo 2',
   'D',
   'A inatividade aumenta o risco de diabetes tipo 2. Sarampo, catapora e caxumba são infecções causadas por vírus.'),
(6, 'O sedentarismo aumenta o risco de qual grupo de problemas?',
   'Hipertensão e doenças do coração', 'Fortalecimento dos ossos', 'Aumento da massa muscular', 'Melhora do equilíbrio',
   'A',
   'Quem se movimenta pouco tem mais chance de desenvolver pressão alta, colesterol elevado e doenças cardiovasculares.'),
(7, 'Por que a falta de atividade física favorece o ganho de peso?',
   'Porque o corpo para de digerir alimentos', 'Porque os músculos produzem gordura sozinhos', 'Porque o corpo gasta menos energia do que consome', 'Porque o metabolismo acelera',
   'C',
   'Quando a energia que entra pelos alimentos supera a que sai pelo movimento e pelas funções do corpo, o excesso fica armazenado como gordura.'),
(8, 'Qual afirmação diferencia corretamente atividade física, exercício e esporte?',
   'São três nomes para a mesma coisa', 'Exercício só existe em academias', 'Atividade física só vale quando há competição', 'Esporte tem regras e objetivos; exercício é movimento planejado e repetido',
   'D',
   'Atividade física é qualquer movimento que gasta energia; exercício é planejado e repetido; esporte tem regras e objetivos, com jogo ou competição.'),
(9, 'A OMS considera a inatividade física:',
   'Um fator sem importância para a saúde', 'Uma condição que só afeta idosos', 'Um problema que só existe em países ricos', 'Um dos principais fatores de risco para doenças crônicas',
   'D',
   'A inatividade física está entre os principais fatores de risco para doenças crônicas e afeta pessoas de todas as idades.'),
(10, 'Qual é um benefício direto da prática regular de esportes para o corpo?',
   'Coração e músculos mais fortes', 'Menos necessidade de dormir', 'Perda de flexibilidade', 'Redução da sede',
   'A',
   'O coração passa a bombear sangue com mais eficiência e os músculos ficam mais fortes e resistentes.'),
(11, 'Esportes com impacto, como corrida e basquete, ajudam principalmente a:',
   'Enfraquecer as articulações', 'Manter os ossos mais fortes', 'Diminuir a coordenação', 'Aumentar o risco de osteoporose',
   'B',
   'O impacto e a força estimulam os ossos a manterem a densidade, o que ajuda a prevenir a osteoporose.'),
(12, 'Qual é o efeito do exercício regular sobre a pressão arterial?',
   'Ajuda a controlá-la', 'Eleva permanentemente a pressão', 'Não tem nenhuma relação com ela', 'Só afeta a pressão de atletas',
   'A',
   'Com o tempo, o exercício regular ajuda a manter a pressão arterial em níveis mais saudáveis.'),
(13, 'Qual esporte é indicado para quem busca exercício de baixo impacto nas articulações?',
   'Salto em altura', 'Natação', 'Basquete', 'Corrida de obstáculos',
   'B',
   'Na água, o peso do corpo é sustentado, o que reduz o impacto sobre joelhos e quadris.'),
(14, 'O que acontece com a frequência cardíaca durante o exercício?',
   'Aumenta para levar mais oxigênio aos músculos', 'Diminui para poupar energia', 'Para por alguns segundos', 'Fica igual à do repouso',
   'A',
   'O coração bate mais rápido para enviar mais sangue e oxigênio aos músculos em atividade.'),
(15, 'Como a atividade física regular costuma influenciar o sono?',
   'Atrapalha o sono de qualquer pessoa', 'Elimina a necessidade de dormir', 'Não tem relação com o sono', 'Ajuda a dormir melhor',
   'D',
   'Pessoas ativas tendem a adormecer mais rápido e a ter um sono de melhor qualidade.'),
(16, 'Qual substância liberada durante o exercício está ligada à sensação de bem-estar?',
   'Colesterol', 'Endorfina', 'Insulina', 'Hemoglobina',
   'B',
   'A endorfina é liberada durante o exercício e contribui para a sensação de prazer e relaxamento depois do esforço.'),
(17, 'A prática de esportes ajuda a reduzir sintomas de:',
   'Miopia', 'Estresse e ansiedade', 'Alergia a poeira', 'Daltonismo',
   'B',
   'O movimento regular ajuda a aliviar o estresse e a ansiedade e melhora o humor.'),
(18, 'Esportes coletivos, como vôlei e futebol, desenvolvem principalmente:',
   'Isolamento e individualismo', 'Desinteresse pelas regras', 'Competição sem limites', 'Cooperação e trabalho em equipe',
   'D',
   'Para vencer em grupo é preciso combinar jogadas, ouvir os colegas e dividir responsabilidades.'),
(19, 'Que valores o esporte ensina além da saúde?',
   'Desrespeito ao árbitro', 'Vencer a qualquer custo', 'Disciplina e respeito às regras e ao adversário', 'Evitar qualquer esforço',
   'C',
   'Treinar com regularidade exige disciplina, e jogar exige respeitar regras, colegas e adversários.'),
(20, 'Como o esporte na escola pode ajudar os estudantes?',
   'Substitui a necessidade de estudar', 'Melhora o convívio entre colegas e a disposição para estudar', 'Reduz a concentração', 'Aumenta o isolamento da turma',
   'B',
   'Estudantes ativos costumam ter mais disposição e concentração, e o esporte cria vínculos entre a turma.'),
(21, 'O que é recomendado antes de começar atividades intensas após muito tempo parado?',
   'Começar já no limite para recuperar o tempo', 'Evitar beber água', 'Procurar orientação de um profissional de saúde ou de Educação Física', 'Pular o aquecimento',
   'C',
   'Quem está parado há muito tempo ou tem alguma condição de saúde deve buscar orientação profissional antes de aumentar a intensidade.'),
(22, 'Para que serve o aquecimento antes do exercício?',
   'Gastar toda a energia do dia', 'Substituir o treino', 'Preparar músculos e articulações e reduzir o risco de lesões', 'Esfriar o corpo',
   'C',
   'O aquecimento eleva aos poucos os batimentos e a temperatura dos músculos, preparando o corpo para o esforço.'),
(23, 'Por que é importante se hidratar durante a atividade física?',
   'Para evitar a transpiração', 'Para substituir o aquecimento', 'Para repor a água perdida no suor', 'Porque a água queima gordura sozinha',
   'C',
   'Pelo suor o corpo perde água e sais minerais. Repor esses líquidos evita cãibras, tontura e queda de rendimento.'),
(24, 'Qual é a melhor forma de começar para quem está sedentário?',
   'Começar aos poucos e aumentar o ritmo gradualmente', 'Treinar o máximo possível no primeiro dia', 'Fazer só um treino por mês', 'Esperar a motivação aparecer sozinha',
   'A',
   'Aumentar tempo e intensidade aos poucos dá ao corpo tempo de se adaptar e reduz o risco de lesões e de desistência.'),
(25, 'Qual destas modalidades pode ser praticada sem equipamentos caros?',
   'Automobilismo', 'Hipismo', 'Esqui aquático', 'Caminhada ou corrida',
   'D',
   'Caminhar e correr exigem apenas um tênis confortável e um espaço seguro, o que torna essas modalidades acessíveis.'),
(26, 'Como identificar uma atividade de intensidade moderada?',
   'Não altera a respiração nem os batimentos', 'Impede qualquer fala', 'Acelera um pouco a respiração e o coração, mas ainda permite conversar', 'Só ocorre dentro de uma academia',
   'C',
   'No teste da fala, na intensidade moderada você consegue conversar; na vigorosa, só dá para falar poucas palavras.'),
(27, 'Manter-se ativo ao longo da vida ajuda as pessoas idosas a:',
   'Perder a autonomia mais cedo', 'Aumentar a fragilidade muscular', 'Evitar o convívio social', 'Manter a autonomia e reduzir o risco de quedas',
   'D',
   'Exercícios de força e equilíbrio mantêm a musculatura e a estabilidade, o que reduz quedas e preserva a independência.'),
(28, 'Qual é o objetivo central deste projeto?',
   'Vender equipamentos esportivos', 'Substituir as aulas de Educação Física', 'Incentivar o esporte para combater doenças causadas pelo sedentarismo', 'Eliminar a competição entre escolas',
   'C',
   'O projeto apoia e incentiva exercícios físicos na forma de esportes como combate às doenças do sedentarismo.'),
(29, 'Por que o conhecimento sobre esporte e saúde importa, segundo o projeto?',
   'Porque sabedoria só serve para provas', 'Porque quem entende os benefícios tem mais chance de cuidar da própria saúde', 'Porque informação substitui a prática', 'Porque só atletas precisam saber',
   'B',
   'A ideia do grupo é que sabedoria também é importante em tudo: entender os benefícios ajuda a decidir melhor.'),
(30, 'Qual combinação de hábitos mais ajuda a prevenir doenças?',
   'Atividade física regular, alimentação equilibrada e sono adequado', 'Só dieta, sem movimento', 'Só treinar muito aos fins de semana', 'Dormir pouco para ter mais tempo de treino',
   'A',
   'Movimento, alimentação equilibrada e bom sono se reforçam. Nenhum deles sozinho substitui os outros.');

-- ---------------------------------------------------------------------
-- EXEMPLO: cadastrar a questão 31 (copie, edite e execute no phpMyAdmin).
-- Não informe o id: ele é gerado sozinho (AUTO_INCREMENT).
--
-- INSERT INTO questoes
--   (enunciado, alternativa_a, alternativa_b, alternativa_c, alternativa_d, resposta_correta, explicacao)
-- VALUES
--   ('Texto da pergunta?', 'Alternativa A', 'Alternativa B', 'Alternativa C', 'Alternativa D', 'B',
--    'Por que a B está certa.');
-- ---------------------------------------------------------------------
