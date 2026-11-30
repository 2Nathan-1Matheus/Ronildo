# Esporte & Saúde

Site educacional sobre a **importância do esporte e da atividade física na vida humana**, desenvolvido em PHP e MySQL. O visitante estuda o tema em cinco módulos, assiste a vídeos explicativos e testa o que aprendeu em uma prova com questões sorteadas.

> Projeto de Educação Física, feito em grupo.

## Sobre o projeto

O objetivo é mostrar, de forma simples, o que o sedentarismo causa no corpo e na rotina e o que o movimento regular muda para melhor. O site **ensina antes de cobrar**: primeiro o curso, depois a prova.

### O que o site tem

| Página | O que faz |
|---|---|
| **Início** (`index.php`) | Apresenta o tema, os dados da OMS sobre sedentarismo e os caminhos para o curso, a prova e os resultados. |
| **Curso** (`curso.php`) | Cinco módulos: o que é sedentarismo, benefícios físicos, benefícios mentais e sociais, doenças do sedentarismo e como começar. Inclui dois vídeos explicativos e marcação de módulos concluídos com barra de progresso. |
| **Prova** (`prova.php`) | Sorteia **10 questões entre as 30** do banco, com a ordem das alternativas embaralhada. Permite voltar e trocar respostas antes de finalizar. Não tem limite de tempo. |
| **Resultados** (`resultados.php`) | Mostra a nota, o desempenho por categoria, a revisão de cada questão com explicação e o histórico das últimas provas. |

### Como funciona por dentro

- O visitante é identificado por um **cookie** (sem cadastro nem login).
- O progresso do curso, os nomes opcionais e o histórico de provas ficam no **banco de dados MySQL**.
- A prova em andamento fica guardada na **sessão** PHP.
- São guardadas as últimas 15 provas de cada visitante.
- As questões são divididas em quatro categorias: Sedentarismo, Corpo, Mente e convívio, e Prática segura. Na revisão, o site indica quais módulos reler conforme os erros.

## Tecnologias

- PHP 8 (usa `never` e outros recursos do PHP 8.1+)
- MySQL / MariaDB, acessado com PDO
- Bootstrap 5.3.3 (por CDN)
- Fonte Nunito Sans (Google Fonts)
- CSS próprio em `style.css`, com variáveis, componentes e layout responsivo

## Estrutura de arquivos

```
├── index.php            Página inicial
├── curso.php            Curso e vídeos
├── prova.php            Prova
├── resultados.php       Resultados e histórico
├── instalar.php         Cria o banco (apagar após o uso)
├── style.css            Identidade visual
├── database/
│   └── schema.sql       Tabelas e as 30 questões
└── includes/
    ├── config.php       Dados de conexão
    ├── db.php           Conexão PDO, sessão, cookie do visitante e funções
    ├── header.php       Cabeçalho, menu e ícones SVG
    └── footer.php       Rodapé
```

## Uso de Inteligência Artificial

Este projeto usou IA como ferramenta de apoio, e o grupo declara isso de forma explícita.

- **Ferramenta:** Claude, da Anthropic.
- **Onde a IA ajudou:** no **redesign visual** do site. Isso inclui o `style.css` (paleta, tipografia, componentes e responsividade), e os ícones SVG e a ilustração do início.

## Direitos

Todos os direitos reservados a Matheus Theodoro, Nathan Gabriel e Nathan Nabas.
