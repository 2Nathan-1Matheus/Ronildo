-- Esporte & Vida - banco de dados
-- Importe este arquivo no phpMyAdmin (ou rode instalar.php).

CREATE DATABASE IF NOT EXISTS esporte_vida CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE esporte_vida;

-- Quem usa o site (identificado por um cookie, sem login)
CREATE TABLE IF NOT EXISTS visitantes (
  id         CHAR(32)    NOT NULL PRIMARY KEY,
  nome       VARCHAR(40) NOT NULL DEFAULT '',
  criado_em  DATETIME    NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Modulos do curso marcados como concluidos
CREATE TABLE IF NOT EXISTS modulos_concluidos (
  visitante_id CHAR(32)   NOT NULL,
  modulo       TINYINT    NOT NULL,
  PRIMARY KEY (visitante_id, modulo),
  FOREIGN KEY (visitante_id) REFERENCES visitantes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Banco de questoes (30)
CREATE TABLE IF NOT EXISTS questoes (
  id          INT          NOT NULL PRIMARY KEY,
  categoria   VARCHAR(40)  NOT NULL,
  enunciado   TEXT         NOT NULL,
  correta     TINYINT      NOT NULL COMMENT 'posicao (0 a 3) da alternativa correta',
  explicacao  TEXT         NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS alternativas (
  questao_id INT      NOT NULL,
  posicao    TINYINT  NOT NULL,
  texto      VARCHAR(255) NOT NULL,
  PRIMARY KEY (questao_id, posicao),
  FOREIGN KEY (questao_id) REFERENCES questoes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Provas finalizadas
CREATE TABLE IF NOT EXISTS tentativas (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  visitante_id CHAR(32)    NOT NULL,
  nome         VARCHAR(40) NOT NULL DEFAULT '',
  pontuacao    TINYINT     NOT NULL,
  total        TINYINT     NOT NULL,
  criado_em    DATETIME    NOT NULL,
  FOREIGN KEY (visitante_id) REFERENCES visitantes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tentativa_itens (
  tentativa_id INT      NOT NULL,
  ordem        TINYINT  NOT NULL,
  questao_id   INT      NOT NULL,
  resposta     TINYINT  NOT NULL,
  acertou      TINYINT(1) NOT NULL,
  PRIMARY KEY (tentativa_id, ordem),
  FOREIGN KEY (tentativa_id) REFERENCES tentativas(id) ON DELETE CASCADE,
  FOREIGN KEY (questao_id)   REFERENCES questoes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Dados: 30 questoes ----------
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (1,'Sedentarismo','Segundo a Organização Mundial da Saúde, qual é o mínimo de atividade física moderada por semana para adultos?',2,'A OMS recomenda de 150 a 300 minutos de atividade moderada por semana para adultos. Menos que 150 já é considerado insuficiente.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (1,0,'30 minutos'),(1,1,'75 minutos'),(1,2,'150 minutos'),(1,3,'600 minutos');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (2,'Sedentarismo','Quanto tempo por dia de atividade moderada a vigorosa a OMS recomenda, em média, para crianças e adolescentes de 5 a 17 anos?',1,'Em média 60 minutos por dia, incluindo atividades que fortaleçam músculos e ossos pelo menos três vezes por semana.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (2,0,'15 minutos'),(2,1,'60 minutos'),(2,2,'120 minutos'),(2,3,'3 horas');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (3,'Sedentarismo','O que significa sedentarismo?',1,'Sedentarismo é a ausência ou o nível muito baixo de atividade física regular, somado a muito tempo sentado ou deitado.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (3,0,'Treinar todos os dias sem descanso'),(3,1,'Falta ou quantidade muito baixa de atividade física regular'),(3,2,'Dormir mais de oito horas por noite'),(3,3,'Seguir uma dieta com poucas calorias');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (4,'Sedentarismo','Qual destes hábitos mais contribui para o sedentarismo na vida moderna?',1,'Horas seguidas sentado, diante de celular, computador ou TV, reduzem o gasto de energia ao longo do dia.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (4,0,'Caminhar até a escola'),(4,1,'Passar horas sentado diante de telas'),(4,2,'Brincar na rua'),(4,3,'Subir escadas');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (5,'Sedentarismo','Qual doença está diretamente associada à falta de atividade física?',1,'A inatividade aumenta o risco de diabetes tipo 2. Sarampo, catapora e caxumba são infecções causadas por vírus.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (5,0,'Sarampo'),(5,1,'Diabetes tipo 2'),(5,2,'Catapora'),(5,3,'Caxumba');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (6,'Sedentarismo','O sedentarismo aumenta o risco de qual grupo de problemas?',0,'Quem se movimenta pouco tem mais chance de desenvolver pressão alta, colesterol elevado e doenças cardiovasculares.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (6,0,'Hipertensão e doenças do coração'),(6,1,'Fortalecimento dos ossos'),(6,2,'Aumento da massa muscular'),(6,3,'Melhora do equilíbrio');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (7,'Sedentarismo','Por que a falta de atividade física favorece o ganho de peso?',0,'Quando a energia que entra pelos alimentos supera a que sai pelo movimento e pelas funções do corpo, o excesso fica armazenado como gordura.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (7,0,'Porque o corpo gasta menos energia do que consome'),(7,1,'Porque o corpo para de digerir alimentos'),(7,2,'Porque os músculos produzem gordura sozinhos'),(7,3,'Porque o metabolismo acelera');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (8,'Sedentarismo','Qual afirmação diferencia corretamente atividade física, exercício e esporte?',1,'Atividade física é qualquer movimento que gasta energia; exercício é planejado e repetido; esporte tem regras e objetivos, com jogo ou competição.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (8,0,'São três nomes para a mesma coisa'),(8,1,'Esporte tem regras e objetivos; exercício é movimento planejado e repetido'),(8,2,'Exercício só existe em academias'),(8,3,'Atividade física só vale quando há competição');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (9,'Sedentarismo','A OMS considera a inatividade física:',1,'A inatividade física está entre os principais fatores de risco para doenças crônicas e afeta pessoas de todas as idades.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (9,0,'Um fator sem importância para a saúde'),(9,1,'Um dos principais fatores de risco para doenças crônicas'),(9,2,'Uma condição que só afeta idosos'),(9,3,'Um problema que só existe em países ricos');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (10,'Corpo','Qual é um benefício direto da prática regular de esportes para o corpo?',0,'O coração passa a bombear sangue com mais eficiência e os músculos ficam mais fortes e resistentes.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (10,0,'Coração e músculos mais fortes'),(10,1,'Menos necessidade de dormir'),(10,2,'Perda de flexibilidade'),(10,3,'Redução da sede');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (11,'Corpo','Esportes com impacto, como corrida e basquete, ajudam principalmente a:',1,'O impacto e a força estimulam os ossos a manterem a densidade, o que ajuda a prevenir a osteoporose.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (11,0,'Enfraquecer as articulações'),(11,1,'Manter os ossos mais fortes'),(11,2,'Diminuir a coordenação'),(11,3,'Aumentar o risco de osteoporose');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (12,'Corpo','Qual é o efeito do exercício regular sobre a pressão arterial?',0,'Com o tempo, o exercício regular ajuda a manter a pressão arterial em níveis mais saudáveis.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (12,0,'Ajuda a controlá-la'),(12,1,'Eleva permanentemente a pressão'),(12,2,'Não tem nenhuma relação com ela'),(12,3,'Só afeta a pressão de atletas');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (13,'Corpo','Qual esporte é indicado para quem busca exercício de baixo impacto nas articulações?',1,'Na água, o peso do corpo é sustentado, o que reduz o impacto sobre joelhos e quadris.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (13,0,'Salto em altura'),(13,1,'Natação'),(13,2,'Basquete'),(13,3,'Corrida de obstáculos');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (14,'Corpo','O que acontece com a frequência cardíaca durante o exercício?',1,'O coração bate mais rápido para enviar mais sangue e oxigênio aos músculos em atividade.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (14,0,'Diminui para poupar energia'),(14,1,'Aumenta para levar mais oxigênio aos músculos'),(14,2,'Para por alguns segundos'),(14,3,'Fica igual à do repouso');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (15,'Corpo','Como a atividade física regular costuma influenciar o sono?',1,'Pessoas ativas tendem a adormecer mais rápido e a ter um sono de melhor qualidade.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (15,0,'Atrapalha o sono de qualquer pessoa'),(15,1,'Ajuda a dormir melhor'),(15,2,'Elimina a necessidade de dormir'),(15,3,'Não tem relação com o sono');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (16,'Mente e convívio','Qual substância liberada durante o exercício está ligada à sensação de bem-estar?',1,'A endorfina é liberada durante o exercício e contribui para a sensação de prazer e relaxamento depois do esforço.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (16,0,'Colesterol'),(16,1,'Endorfina'),(16,2,'Insulina'),(16,3,'Hemoglobina');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (17,'Mente e convívio','A prática de esportes ajuda a reduzir sintomas de:',0,'O movimento regular ajuda a aliviar o estresse e a ansiedade e melhora o humor.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (17,0,'Estresse e ansiedade'),(17,1,'Miopia'),(17,2,'Alergia a poeira'),(17,3,'Daltonismo');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (18,'Mente e convívio','Esportes coletivos, como vôlei e futebol, desenvolvem principalmente:',1,'Para vencer em grupo é preciso combinar jogadas, ouvir os colegas e dividir responsabilidades.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (18,0,'Isolamento e individualismo'),(18,1,'Cooperação e trabalho em equipe'),(18,2,'Desinteresse pelas regras'),(18,3,'Competição sem limites');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (19,'Mente e convívio','Que valores o esporte ensina além da saúde?',0,'Treinar com regularidade exige disciplina, e jogar exige respeitar regras, colegas e adversários.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (19,0,'Disciplina e respeito às regras e ao adversário'),(19,1,'Desrespeito ao árbitro'),(19,2,'Vencer a qualquer custo'),(19,3,'Evitar qualquer esforço');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (20,'Mente e convívio','Como o esporte na escola pode ajudar os estudantes?',0,'Estudantes ativos costumam ter mais disposição e concentração, e o esporte cria vínculos entre a turma.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (20,0,'Melhora o convívio entre colegas e a disposição para estudar'),(20,1,'Substitui a necessidade de estudar'),(20,2,'Reduz a concentração'),(20,3,'Aumenta o isolamento da turma');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (21,'Prática segura','O que é recomendado antes de começar atividades intensas após muito tempo parado?',1,'Quem está parado há muito tempo ou tem alguma condição de saúde deve buscar orientação profissional antes de aumentar a intensidade.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (21,0,'Começar já no limite para recuperar o tempo'),(21,1,'Procurar orientação de um profissional de saúde ou de Educação Física'),(21,2,'Evitar beber água'),(21,3,'Pular o aquecimento');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (22,'Prática segura','Para que serve o aquecimento antes do exercício?',0,'O aquecimento eleva aos poucos os batimentos e a temperatura dos músculos, preparando o corpo para o esforço.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (22,0,'Preparar músculos e articulações e reduzir o risco de lesões'),(22,1,'Gastar toda a energia do dia'),(22,2,'Substituir o treino'),(22,3,'Esfriar o corpo');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (23,'Prática segura','Por que é importante se hidratar durante a atividade física?',0,'Pelo suor o corpo perde água e sais minerais. Repor esses líquidos evita cãibras, tontura e queda de rendimento.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (23,0,'Para repor a água perdida no suor'),(23,1,'Para evitar a transpiração'),(23,2,'Para substituir o aquecimento'),(23,3,'Porque a água queima gordura sozinha');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (24,'Prática segura','Qual é a melhor forma de começar para quem está sedentário?',1,'Aumentar tempo e intensidade aos poucos dá ao corpo tempo de se adaptar e reduz o risco de lesões e de desistência.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (24,0,'Treinar o máximo possível no primeiro dia'),(24,1,'Começar aos poucos e aumentar o ritmo gradualmente'),(24,2,'Fazer só um treino por mês'),(24,3,'Esperar a motivação aparecer sozinha');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (25,'Prática segura','Qual destas modalidades pode ser praticada sem equipamentos caros?',3,'Caminhar e correr exigem apenas um tênis confortável e um espaço seguro, o que torna essas modalidades acessíveis.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (25,0,'Automobilismo'),(25,1,'Hipismo'),(25,2,'Esqui aquático'),(25,3,'Caminhada ou corrida');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (26,'Prática segura','Como identificar uma atividade de intensidade moderada?',1,'No teste da fala, na intensidade moderada você consegue conversar; na vigorosa, só dá para falar poucas palavras.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (26,0,'Não altera a respiração nem os batimentos'),(26,1,'Acelera um pouco a respiração e o coração, mas ainda permite conversar'),(26,2,'Impede qualquer fala'),(26,3,'Só ocorre dentro de uma academia');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (27,'Prática segura','Manter-se ativo ao longo da vida ajuda as pessoas idosas a:',1,'Exercícios de força e equilíbrio mantêm a musculatura e a estabilidade, o que reduz quedas e preserva a independência.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (27,0,'Perder a autonomia mais cedo'),(27,1,'Manter a autonomia e reduzir o risco de quedas'),(27,2,'Aumentar a fragilidade muscular'),(27,3,'Evitar o convívio social');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (28,'Projeto','Qual é o objetivo central deste projeto?',0,'O projeto apoia e incentiva exercícios físicos na forma de esportes como combate às doenças do sedentarismo.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (28,0,'Incentivar o esporte para combater doenças causadas pelo sedentarismo'),(28,1,'Vender equipamentos esportivos'),(28,2,'Substituir as aulas de Educação Física'),(28,3,'Eliminar a competição entre escolas');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (29,'Projeto','Por que o conhecimento sobre esporte e saúde importa, segundo o projeto?',1,'A ideia do grupo é que sabedoria também é importante em tudo: entender os benefícios ajuda a decidir melhor.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (29,0,'Porque sabedoria só serve para provas'),(29,1,'Porque quem entende os benefícios tem mais chance de cuidar da própria saúde'),(29,2,'Porque informação substitui a prática'),(29,3,'Porque só atletas precisam saber');
INSERT INTO questoes (id,categoria,enunciado,correta,explicacao) VALUES (30,'Corpo','Qual combinação de hábitos mais ajuda a prevenir doenças?',0,'Movimento, alimentação equilibrada e bom sono se reforçam. Nenhum deles sozinho substitui os outros.');
INSERT INTO alternativas (questao_id,posicao,texto) VALUES (30,0,'Atividade física regular, alimentação equilibrada e sono adequado'),(30,1,'Só dieta, sem movimento'),(30,2,'Só treinar muito aos fins de semana'),(30,3,'Dormir pouco para ter mais tempo de treino');
