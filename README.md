# Programação de Sistemas — Turma 34

Repositório de apoio da turma 34 da disciplina **Programação de Sistemas**.
Contém os slides (PDF e PPTX) de cada aula, os exemplos de código em **PHP**, **SQL** e **HTML**,
os **recaps** de conteúdo das aulas realizadas e os **desafios** de encerramento dos módulos.

> **Disciplina:** Programação de Sistemas
> **Docente responsável:** Thiago Bastos Cerqueira
> **Duração prevista:** 10 meses · **Carga horária:** 2 horas por aula
> **Público:** turma 34

---

## 📬 Contato

Dúvidas sobre o material, sugestão de melhoria ou proposta de colaboração?

**Luis Felipe Araujo Lima** — responsável pelos recaps e exemplos do repositório

[![LinkedIn](https://img.shields.io/badge/LinkedIn-luis--felipe--304a96228-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/luis-felipe-304a96228/)

[<https://www.linkedin.com/in/luis-felipe-304a96228/>](https://www.linkedin.com/in/luis-felipe-304a96228/)

Issues e pull requests são bem-vindos — use a aba **Issues** para abrir discussões sobre
o conteúdo das aulas.

---

## 🚀 Como Clonar e Utilizar este Repositório

### 1. Pré-requisitos

Para seguir os exemplos, você vai precisar de:

| Ferramenta | Para quê | Download |
|---|---|---|
| **Git** | Clonar o repositório e versionar seu código | <https://git-scm.com/downloads> |
| **PHP 8.0+** | Interpretador que executa os scripts | <https://www.php.net/downloads.php> |
| **MySQL 8+** (ou XAMPP) | Executar os scripts `.sql` do Módulo 4 e os exemplos de PDO do Módulo 5 | <https://dev.mysql.com/downloads/> |
| **VS Code** | Editor de código (recomendado) + extensão **PHP Intelephense** | <https://code.visualstudio.com> |

Verificando se o PHP está instalado:

```bash
php -v
```

### 2. Clonar o repositório

```bash
git clone https://github.com/Felipefsa03/turma-34.git
cd turma-34
```

Se preferir clonar direto do GitHub pelo navegador: botão **Code → Download ZIP**.

### 3. Configurar seu Git

Uma única vez por máquina, para assinar seus commits:

```bash
git config --global user.name "Seu Nome"
git config --global user.email "seu.email@exemplo.com"
```

### 4. Rodar os exemplos

Cada aula tem sua própria pasta com um `index.php`. Abra o terminal dentro da pasta da
aula desejada e escolha entre:

**Navegador (servidor local embutido do PHP):**

```bash
php -S localhost:8000
```

Depois acesse <http://localhost:8000> no navegador. Use `Ctrl + C` no terminal para
encerrar o servidor.

**Terminal (execução direta, mais rápida para scripts):**

```bash
php index.php
```

> 💡 O `desafio.php` da Aula 04 **precisa** ser executado no terminal, porque usa
> `readline()`. Rode com `php desafio.php` — ele recebe as respostas digitadas.
> Para automatizar um teste completo, encadeie a entrada:
>
> ```bash
> printf '1\nAna Souza\n22\n2\n9\n8\n3\n4\n' | php desafio.php
> ```

**SQL (Aulas 12 a 16):**

```bash
mysql -u root -p < Aula16/index.sql
```

Ou abra o arquivo `.sql` no MySQL Workbench, DBeaver ou phpMyAdmin e execute por blocos.
Cada aula de SQL tem seu script: [`Aula13/index.sql`](Aula13/index.sql) (DDL + CRUD),
[`Aula14/index.sql`](Aula14/index.sql) (prática de JOIN) e
[`Aula16/index.sql`](Aula16/index.sql) (consultas avançadas + projeto `escola_sql`).

> 💡 Antes de executar um script que usa `DROP`, leia os comentários: ele recria as tabelas
> didáticas. Em caso de dúvida, use um banco separado.

**Formulários HTML + PHP (Aulas 18 e 19):**

Esses exemplos usam formulários e a superglobal `$_POST`, então **precisam** do servidor local —
pelo terminal, `$_POST` chega sempre vazio. Inicie o servidor na **raiz do repositório** (o
formulário da Aula 18 aponta para `../Aula18/index.php`) e acesse:

```bash
php -S localhost:8000
```

| URL | O que você encontra |
|---|---|
| <http://localhost:8000/Aula18/index.html> | formulário de nome, e-mail e idade; a resposta é montada pelo `index.php` |
| <http://localhost:8000/Aula19/login/index.html> | mini sistema de cadastro e login (hash de senha + sessão) |
| <http://localhost:8000/Aula19/hotel/index.html> | atividade: cadastro e login de hóspede, com reservas |

> 💡 Em `hotel/`, os cadastros ficam no arquivo `usuarios.php` da própria pasta (criado
> automaticamente e ignorado pelo Git); para testar sem se cadastrar, use o usuário de teste
> indicado na página de login. O `login/` da Aula 19 usa um array em `dtb.php`, com o usuário
> `wagner` / `123456`. Já a `padaria/` (Aula 20) usa **MySQL + PDO** para os clientes.

**PDO + MySQL (Aula 20):**

Os projetos `produtos` (CRUD + busca + edição + exclusão) e `padaria` (cadastro/login com PDO)
usam **MySQL + `pdo_mysql`** com `conexao.php`. Crie os bancos `loja_pdo` e `padaria` com os
respectivos `schema.sql`, configure `DB_USER` / `DB_PASS`, e veja
[`Aula20/recap-aula-20.md`](Aula20/recap-aula-20.md). Servidor na **raiz do repositório**
(`php -S localhost:8000`) e acesse:

| URL | O que você encontra |
|---|---|
| <http://localhost:8000/Aula20/produtos/index.php> | projeto dos slides: CRUD de produtos com PDO, busca, edição e exclusão |
| <http://localhost:8000/Aula20/padaria/index.html> | atividade: cadastro e login de cliente (PDO) + pedido em sessão |

**Desafio da semana da Aula 20:** [`Aula20/Desafio.md`](Aula20/Desafio.md).

### 5. Contribuir com o repositório

```bash
git status                      # ver o que mudou
git add .                       # selecionar as alterações
git commit -m "descrição curta" # salvar o snapshot
git push                        # enviar para o GitHub
```

Prefira **commits pequenos e atômicos**, com mensagens claras (ex.: `feat: adiciona
exercício de switch`). Nunca commite senhas, tokens ou dados sensíveis.

---

## 📂 Estrutura do Repositório

```
turma-34/
├── README.md                 # Você está aqui
├── Aula1/                    # Introdução à Programação, Git e PHP
│   ├── Introdução à Programação, Git e PHP.pdf
│   ├── Apresentação COUDE - Luis Felipe.pdf
│   ├── recap-aula-01.md      # Recap de conteúdo da aula
│   └── imagens de apoio/
├── Aula2/                    # Ambiente de Desenvolvimento, Terminal & PHP Local
│   ├── Ambiente de Desenvolvimento e Terminal PHP.pdf
│   ├── index.php             # Exemplos práticos
│   └── recap-aula-02.md
├── Aula3/                    # Fundamentos PHP (parte 1)
│   ├── Fundamentos PHP.pdf
│   ├── index.php             # Testes de cada tema trabalhado
│   └── recap-aula-03.md
├── Aula4/                    # Fundamentos PHP (parte 2)
│   ├── Fundamentos PHP.pdf
│   ├── index.php             # Tipos, coerção, entrada de dados e condicionais
│   ├── desafio.php           # Desafio das Aulas 03 e 04 (com solução)
│   └── recap-aula-04.md
├── Aula5/                    # Fundamentos PHP (revisão + laços de repetição)
│   ├── Fundamentos_PHP_Revisao_e_Lacos.pdf
│   ├── index.php             # Revisão 3.1–3.5 + introdução a 3.6
│   └── recap-aula-05.md
├── Aula6/                    # Fundamentos PHP (prática de 3.1–3.5)
│   ├── index.php             # 8 desafios resolvidos em aula
│   ├── recap-aula-06.md
│   └── Desafio.md            # Desafio "Cine PHP" (integra tudo)
├── Aula7/                    # Laços de repetição (3.6) + aula extra de Engenharia de Software
│   ├── Antes de Codar - Processo de Desenvolvimento de Software.pdf
│   ├── index.php             # while, do-while, for e foreach na prática
│   ├── recap-aula-07.md
│   └── recap-extra-processo-desenvolvimento.md
├── Aula8/                    # Arrays, funções, strings, debugging e projeto
│   ├── Fundamentos do PHP_ Arrays, Funções e Projeto Prático.pdf
│   ├── index.php             # exemplos 3.7–3.12 + menu interativo
│   ├── wagner.php            # classe com getters e setters
│   └── recap-aula-08.md
├── Aula9/                    # Funções com tipos, switch, readline e calculadora
│   ├── Fundamentos do PHP_ Arrays, Funções e Projeto Prático.pdf
│   ├── index.php
│   └── recap-aula-09.md
├── Aula10/                   # Desafio de encerramento do Módulo 3
│   ├── Fundamentos do PHP_ Arrays, Funções e Projeto Prático.pdf
│   ├── Desafio.md            # Desafio do módulo (2 desafios)
│   ├── RegrasDesafio.md      # Regras complementares
│   ├── recap-aula-10.md
│   └── index.txt
├── Aula11/                   # Prática PHP: sistema de notas
│   └── notas.php             # média ponderada + presença + validação
├── Aula12/                   # Primeiros passos com Banco de Dados e MySQL
│   ├── Banco de Dados e MySQL.pdf
│   └── index.php             # carrinho em PHP (prática de arrays/funções)
├── Aula13/                   # SQL: DDL e CRUD (Loja Byte)
│   ├── Bancos_de_Dados_Relacionais_SQL_Luis_Felipe.pdf
│   ├── index.sql             # banco, tabelas, CRUD, JOINs e agregações
│   ├── desafio.md            # Desafio de CRUD
│   └── recap-aula-13.md
├── Aula14/                   # SQL: JOINs e agregações
│   ├── Bancos_de_Dados_Relacionais_SQL_Luis_Felipe.pdf
│   ├── index.sql             # prática de tabelas relacionadas
│   ├── desafio.md            # Desafio de JOINs + agregações
│   └── recap-aula-14.md
├── Aula15/                   # SQL: modelagem e consolidação (4.3–4.6)
│   ├── Bancos_de_Dados_Relacionais_SQL_Luis_Felipe.pdf
│   └── recap-aula-15.md      # MER, PK/FK, CRUD, JOIN e agregações
├── Aula16/                   # SQL avançado + projeto final (4.7–4.9)
│   ├── SQL_Apresentacao_Completa_Modulos_4_3_a_4_9.pdf
│   ├── index.sql             # subqueries, EXISTS, EXPLAIN, cenários e escola_sql
│   ├── recap-aula-16.md
│   └── Desafio.md            # Desafio de encerramento do Módulo 4
├── Aula17/                   # Módulo 5 — Desenvolvimento Web com PHP (abertura)
│   ├── Desenvolvimento_Web_com_PHP (1).pptx   # deck do Módulo 5 (38 slides)
│   └── recap-aula-17.md      # HTTP e arquitetura em camadas (5.1–5.2)
├── Aula18/                   # Dados da requisição, PDO e SQL Injection
│   ├── Desenvolvimento_Web_com_PHP (1).pptx
│   ├── index.html            # formulário de nome, e-mail e idade
│   ├── index.php             # recebe o POST e monta a resposta
│   └── recap-aula-18.md      # superglobais, PDO e SQL Injection (5.3–5.4)
├── Aula19/                   # Cookies, sessões e segurança + cadastro e login
│   ├── Desenvolvimento_Web_com_PHP (1).pptx
│   ├── recap-aula-19.md      # cookies, sessões e segurança (5.5–5.7)
│   ├── login/                # mini sistema de cadastro e login
│   │   ├── index.html        # página inicial: cadastre-se ou faça login
│   │   ├── cadastro.html     # formulário de cadastro
│   │   ├── cadastro.php      # validação simples + password_hash()
│   │   ├── login.html        # formulário de login
│   │   ├── login.php         # password_verify() + session_start()
│   │   ├── dtb.php           # "banco" provisório: array $users com hashes
│   │   └── index.php         # variação do cadastro, redireciona para login.php
│   └── hotel/                # atividade: login do hóspede + reservas na sessão
│       ├── index.html        # página inicial
│       ├── cadastro.html     # formulário de cadastro
│       ├── cadastro.php      # valida, aplica password_hash() e salva
│       ├── login.html        # formulário de login
│       ├── login.php         # password_verify() + session_regenerate_id()
│       ├── area.php          # página restrita: reservas do hóspede
│       ├── logout.php        # encerra a sessão
│       ├── comum.php         # sessão segura + funções de apoio
│       └── dtb.php           # usuários salvos em usuarios.php (gerado pelo cadastro)
└── Aula20/                   # PDO: conexão, prepared statements e CRUD + desafio
    ├── PHP_PDO_20_slides.pptx   # slides da aula (20 slides): PDO + CRUD
    ├── recap-aula-20.md      # PDO: conexão segura, prepared statements, CRUD, projeto web + links
    ├── Desafio.md            # desafio da semana: projeto `produtos` com PDO + MySQL
    ├── produtos/             # projeto dos slides: CRUD completo com PDO
    │   ├── conexao.php       # conexão PDO compartilhada
    │   ├── schema.sql        # banco loja_pdo + tabela produtos + dados de teste
    │   ├── validar.php       # validação, CSRF e escape de saída
    │   ├── index.php         # listagem + busca por nome (LIKE)
    │   ├── novo.php          # formulário de cadastro
    │   ├── salvar.php        # validação + INSERT
    │   ├── editar.php        # busca por id + formulário preenchido
    │   ├── atualizar.php     # validação + UPDATE
    │   ├── excluir.php       # POST + DELETE
    │   └── estilo.css        # interface do CRUD
    └── padaria/              # atividade: login + pedido em sessão, clientes no MySQL
        ├── index.html        # página inicial
        ├── cadastro.html     # formulário de cadastro
        ├── cadastro.php      # validação + password_hash() + INSERT via PDO
        ├── login.html        # formulário de login
        ├── login.php         # password_verify() + session_regenerate_id()
        ├── area.php          # página restrita: pedido no cardápio
        ├── logout.php        # encerra a sessão
        ├── comum.php         # sessão segura + funções de apoio
        ├── conexao.php       # conexão PDO com o banco `padaria`
        ├── schema.sql        # banco padaria + tabela clientes + usuários de teste
        └── dtb.php           # funções de clientes usando PDO
```

A organização segue o padrão **`Aula<n>/`**, e dentro de cada pasta:

- 📄 **Arquivos `.pdf`** — os slides apresentados em aula (material de apoio)
- 📊 **Arquivos `.pptx`** — slides editáveis, usados a partir do Módulo 5 (Aula 17 em diante)
- 📝 **`recap-aula-<n>.md`** — o resumo do conteúdo, com links para aprofundar
- 💻 **`index.php`** — exemplos executáveis em PHP escritos durante a aula
- 🌐 **Arquivos `.html`** — formulários e páginas que enviam dados para o PHP
- 🗄️ **`index.sql`** — scripts executáveis em um cliente MySQL
- 🏆 **`Desafio.md` / `desafio.md`** — desafios de fixação e de encerramento de módulo

---

## 📄 Sobre os Slides (PDF e PPTX)

Os PDFs e PPTXs são os **slides originais de cada aula**. Eles servem como material de
consulta rápida — são o complemento visual do que está escrito nos recaps.

**Importante:** os PDFs são **somente leitura**; a partir do Módulo 5 os slides também são
entregues em `.pptx`, que é um formato editável. Nas aulas com recap, o conteúdo também está
nos arquivos Markdown (`recap-aula-*.md`), editáveis e fáceis de ler no GitHub e no celular;
quando há código, ele está nos arquivos `.php`/`.sql`/`.html`.

| Slide | Aula | Assunto |
|---|---|---|
| `Introdução à Programação, Git e PHP.pdf` | 01 | Programação, sistemas, lógica, fluxogramas e Git |
| `Apresentação COUDE - Luis Felipe.pdf` | 01 | Contextualização do curso e da turma |
| `Ambiente de Desenvolvimento e Terminal PHP.pdf` | 02 | IDE, terminal, CLI e servidor local |
| `Fundamentos PHP.pdf` (Aula 03) | 03 | Saída de dados, variáveis, constantes e operadores |
| `Fundamentos PHP.pdf` (Aula 04) | 04 | Tipos e coerção, entrada de dados e condicionais |
| `Fundamentos_PHP_Revisao_e_Lacos.pdf` | 05 | Revisão dos fundamentos (3.1–3.5) e laços de repetição (3.6) |
| `Antes de Codar - Processo de Desenvolvimento de Software.pdf` | 07 (extra) | Processo de desenvolvimento, requisitos, arquitetura, planejamento e validação |
| `Fundamentos do PHP_ Arrays, Funções e Projeto Prático.pdf` | 08 | Arrays, funções, strings, debugging, projeto e getters/setters |
| `Fundamentos do PHP_ Arrays, Funções e Projeto Prático.pdf` (Aula 09) | 09 | Funções tipadas, `switch`, `readline()` e calculadora no terminal |
| `Fundamentos do PHP_ Arrays, Funções e Projeto Prático.pdf` (Aula 10) | 10 | Revisão final para o desafio do Módulo 3 |
| `Banco de Dados e MySQL.pdf` | 12 | Conceitos de banco de dados, MySQL e primeiros comandos |
| `Bancos_de_Dados_Relacionais_SQL_Luis_Felipe.pdf` (Aula 13) | 13 | DDL, CRUD e transações na Loja Byte |
| `Bancos_de_Dados_Relacionais_SQL_Luis_Felipe.pdf` (Aula 14) | 14 | JOINs, agregações, `GROUP BY` e `HAVING` |
| `Bancos_de_Dados_Relacionais_SQL_Luis_Felipe.pdf` (Aula 15) | 15 | Modelagem (MER, PK/FK) e consolidação de 4.3–4.6 |
| `SQL_Apresentacao_Completa_Modulos_4_3_a_4_9.pdf` | 16 | Subqueries, `EXISTS`, `EXPLAIN`, cenários e projeto final |
| `Desenvolvimento_Web_com_PHP (1).pptx` (Aula 17) | 17 | **Abertura do Módulo 5** — protocolo HTTP (ciclo de requisição e resposta, verbos, status codes, headers) e arquitetura back-end ↔ banco |
| `Desenvolvimento_Web_com_PHP (1).pptx` (Aula 18) | 18 | Dados da requisição (`$_GET`, `$_POST`, `$_SERVER`), PDO (conexão, prepared statements, resultados, erros) e SQL Injection |
| `Desenvolvimento_Web_com_PHP (1).pptx` (Aula 19) | 19 | Cookies, sessões, autenticação e segurança (hash de senhas, HTTPS, CSRF) + projeto do módulo |
| `PHP_PDO_20_slides.pptx` | 20 | **PDO + CRUD** — conexão segura, prepared statements, `SELECT`/`INSERT`/`UPDATE`/`DELETE`, projeto web `produtos`, exercícios |

> 💡 O deck de 31 slides aparece nas Aulas 13, 14 e 15; na Aula 16 ele foi estendido para 50
> slides com os módulos 4.7 a 4.9. A partir da Aula 17 os slides são entregues em `.pptx`: o deck
> **Desenvolvimento Web com PHP** (38 slides, módulos 5.1 a 5.7) é o mesmo nas Aulas 17, 18 e 19.
> Na Aula 20 os slides são **`PHP_PDO_20_slides.pptx`** (20 slides): **PDO + CRUD** no `produtos`.
> Novos slides serão adicionados a cada encontro, sempre na pasta da aula correspondente.

---

## 📖 Ementa do Curso

Desenvolvimento de competências técnicas em lógica de programação, desenvolvimento web e
integração de sistemas, com ênfase em aplicação prática e progressiva. A disciplina
abrange fundamentos de pensamento computacional, versionamento de código com Git,
programação back-end em PHP, modelagem e manipulação de bancos de dados relacionais com
MySQL, desenvolvimento de interfaces com HTML, CSS e JavaScript, consumo e criação de APIs
REST, programação orientada a objetos, padrão de arquitetura MVC e desenvolvimento
profissional com o framework Laravel. A abordagem é *competency-based*, orientada a projetos
reais e alinhada às demandas do mercado de desenvolvimento de software.

### Módulos do Conteúdo Programático

**1 · Introdução** — como sistemas funcionam, lógica de programação e versionamento
```
1.1  O que é programação e como sistemas reais funcionam
1.2  Lógica computacional
     1.2.1  Algoritmos
     1.2.2  Fluxogramas
1.3  Entrada, processamento e saída de dados
1.4  Git e GitHub I
     1.4.1  Configuração inicial
             1.4.1.1  Identidade
             1.4.1.2  Chave SSH
             1.4.1.3  Repositório remoto
     1.4.2  Comandos essenciais (init, clone, add, commit, push, pull)
     1.4.3  Boas práticas de commit
1.5  Introdução ao PHP e ambiente de desenvolvimento
```

**2 · Ambiente de Desenvolvimento** — IDE, terminal e servidor local
```
2.1  IDE
     2.1.1  Configuração
2.2  Terminal
     2.2.1  Navegação
     2.2.2  Execução de scripts PHP via CLI
     2.2.3  Servidor de desenvolvimento do PHP local
     2.2.4  XAMPP (gerenciamento do banco de dados MySQL)
```

**3 · Fundamentos PHP** — a base da linguagem
```
3.1  Saída de dados
3.2  Variáveis, constantes e operadores (aritméticos, relacionais, lógicos)
3.3  Tipos de dados e coerção de tipos
3.4  Entrada de dados
3.5  Estruturas condicionais
     3.5.1  if/else
     3.5.2  switch
     3.5.3  Operador ternário
3.6  Laços de repetição
     3.6.1  while      3.6.2  for      3.6.3  foreach      3.6.4  do-while
3.7  Arrays
     3.7.1  Indexados      3.7.2  Associativos      3.7.3  Multidimensionais
3.8  Funções
     3.8.1  Declaração    3.8.2  Parâmetros    3.8.3  Argumentos
     3.8.4  Retorno       3.8.5  Escopo        3.8.6  Funções anônimas
3.9  Manipulação de strings
3.10 Funções nativas do PHP
3.11 Debugging
3.12 Projeto: Calculadora + sistema de notas com regras reais + menu simples
```

**4 · Banco de Dados** — MySQL, modelagem e consultas
```
4.1  Conceitos de banco de dados relacional
4.2  MySQL
     4.2.1  Configuração      4.2.2  Administração
     4.2.3  CLI                4.2.4  Workbench
4.3  Modelagem
     4.3.1  MER     4.3.2  Entidades     4.3.3  Atributos     4.3.4  Relacionamentos
4.4  CRUD
     4.4.1  Create   4.4.2  Read   4.4.3  Update   4.4.4  Delete
4.5  JOIN
4.6  Funções de agregação
     4.6.1  COUNT    4.6.2  SUM    4.6.3  AVG
     4.6.4  MIN/MAX  4.6.5  GROUP BY    4.6.6  HAVING
4.7  Consultas avançadas
     4.7.1  Subqueries     4.7.2  Consultas aninhadas     4.7.3  Otimização básica
4.8  Cenários de consultas
     4.8.1  Relatórios     4.8.2  Rankings     4.8.3  Cruzamento de dados
4.9  Projeto: Sistema de alunos com banco de dados
```

**5 · Desenvolvimento Web com PHP** — HTTP, PDO, segurança e sessões
```
5.1  Protocolo HTTP
     5.1.1  Ciclo de requisição e respostas    5.1.2  Verbos
     5.1.3  Status codes                      5.1.4  Headers
5.2  Integração back-end ↔ banco de dados
     5.2.1  Arquitetura e responsabilidades
5.3  PDO
     5.3.1  Superglobais → $_GET, $_POST, $_SERVER
     5.3.2  Conexão segura          5.3.3  Prepared statements
     5.3.4  Tratamento de resultados 5.3.5  Tratamento de erros, exceções e debugging
5.4  SQL Injection
     5.4.1  Vulnerabilidades   5.4.2  Vetores de ataque   5.4.3  Prevenção com PDO
5.5  Cookies
     5.5.1  Criação   5.5.2  Leitura   5.5.3  Expiração   5.5.4  Casos de uso
5.6  Sessões
     5.6.1  Gerenciamento de estado   5.6.2  Autenticação   5.6.3  Controle de acesso
5.7  Segurança básica
     5.7.1  Hashing de senhas   5.7.2  HTTPS   5.7.3  CSRF
```

**6 · HTML + CSS** — interfaces semânticas e responsivas
```
6.1  HTML semântico
6.2  Formulários
6.3  Integração com PHP
6.4  CSS
     6.4.1  Seletores     6.4.2  Especificidade
     6.4.3  Box model    6.4.4  Unidades de medida
6.5  Flexbox
6.6  Grid Layout
6.7  Design responsivo e media queries
6.8  Projeto: Interface completa e responsiva para o sistema de alunos
```

**7 · JavaScript** — interatividade no front-end
```
7.1  Variáveis
     7.1.1  Tipos      7.1.2  Hoisting
7.2  Funções
     7.2.1  Arrow functions    7.2.2  Callbacks
7.3  DOM
     7.3.1  Seleção      7.3.2  Manipulação
7.4  Eventos
     7.4.1  Listeners    7.4.2  Propagação    7.4.3  Delegação
7.5  Validação de formulários em tempo real
7.6  Projeto: Formulários inteligentes com feedback visual e validação dinâmica
```

**8 · APIs + Fetch** — comunicação desacoplada
```
8.1  JSON
     8.1.1  Estrutura    8.1.2  Serialização (json_encode)    8.1.3  Deserialização (json_decode)
8.2  API REST em PHP
     8.2.1  Endpoints    8.2.2  Verbos HTTP    8.2.3  Status codes semânticos
8.3  Consumo de API com Fetch API e tratamento de respostas
8.4  Programação assíncrona e tratamento de erros em cadeia
     8.4.1  async/await
8.5  Projeto: Sistema com comunicação desacoplada via API REST
```

**9 · POO + MVC** — arquitetura de software
```
9.1  Classes         9.2  Objetos        9.3  Atributos     9.4  Métodos
9.5  Construtores    9.6  Encapsulamento 9.7  Herança       9.8  Polimorfismo
9.9  Interfaces      9.10 Namespaces    9.11 Autoload PSR-4
9.12 Padrão arquitetural MVC
     9.12.1  Separação de responsabilidades
9.13 Implementação de MVC puro
9.14 Projeto: Refatoração do sistema existente para arquitetura MVC com POO
```

**10 · Git e GitHub II** — colaboração em equipe
```
10.1 Fluxo de trabalho com branches
     10.1.1  Criação    10.1.2  Merge    10.1.3  Conflitos
10.2 Colaboração via Pull Request
```

**11 · Composer** — gerenciamento de dependências
```
11.1 Gerenciamento de dependências
11.2 Autoload PSR-4 e estrutura de pacotes
11.3 Publicação, instalação e atualização via Packagist
```

**12 · Framework — Laravel** — desenvolvimento profissional
```
12.1 Arquitetura do Laravel
      12.1.1  Estrutura de diretórios      12.1.2  Ciclo de vida da requisição
12.2 Migrations
      12.2.1  Versionamento de schema     12.2.2  Criação de tabelas     12.2.3  Rollback
12.3 Rotas
      12.3.1  Web     12.3.2  API     12.3.3  Parâmetros dinâmicos     12.3.4  Agrupamento
12.4 Controllers
      12.4.1  Organização da lógica de negócio      12.4.2  Resource Controllers
12.5 Models e Eloquent ORM
      12.5.1  Relacionamentos   12.5.2  Escopos    12.5.3  Mass assignment
12.6 Blade
      12.6.1  Templates   12.6.2  Layouts   12.6.3  Componentes   12.6.4  Diretivas
12.7 Middleware
      12.7.1  Criação    12.7.2  Registro    12.7.3  Uso para autenticação
      12.7.4  Autorização    12.7.5  Logging
12.8 Auth
      12.8.1  Sistema de autenticação nativo     12.8.2  Proteção de rotas
12.9 Projeto: Sistema completo e funcional desenvolvido em Laravel
```

**13 · Projeto Final** — entrega completa
```
13.1 Autenticação segura com controle de perfis e sessão
13.2 CRUD completo com validação no back-end e front-end
13.3 API REST consumida pelo front-end via Fetch/Async-Await
13.4 Interface responsiva e semântica
13.5 Arquitetura MVC com separação clara de responsabilidades
13.6 Versionamento completo do projeto com Git e GitHub
```

---

## 🎯 Objetivos do Curso

### Geral
Desenvolver competências em lógica de programação e desenvolvimento de sistemas web,
capacitando o aluno a projetar, implementar e integrar aplicações utilizando tecnologias
como PHP, banco de dados, JavaScript e frameworks, por meio de uma abordagem prática e
orientada a projetos.

### Específicos
- Aplicar lógica de programação na resolução de problemas reais utilizando PHP como
  linguagem principal de back-end
- Aprendizagem baseada em projetos (*Project Based Learning*), com desenvolvimento de
  sistemas progressivos ao longo do curso
- Utilizar Git e GitHub como ferramentas de versionamento e colaboração ao longo de todo
  o curso
- Modelar, criar e manipular bancos de dados relacionais com MySQL, utilizando consultas
  avançadas e boas práticas de segurança
- Construir interfaces web semânticas, responsivas e acessíveis com HTML5, CSS3 e JavaScript
- Criar e consumir APIs REST, integrando front-end e back-end de forma desacoplada
- Implementar aplicações orientadas a objetos seguindo o padrão arquitetural MVC
- Desenvolver sistemas profissionais utilizando o framework Laravel, com autenticação,
  middlewares e ORM
- Entregar um projeto final funcional e documentado, simulando um ambiente real de
  desenvolvimento de software

---

## 🧪 Metodologia

O curso é baseado em **aprender fazendo** (*learn by doing*), com aulas expositivas
dialogadas, *live coding*, resolução de problemas em tempo real e *debugging* guiado.
Cada módulo termina com um mini-projeto que consolida as competências adquiridas, e a
avaliação é **contínua e processual**, considerando a evolução ao longo do curso.

O versionamento com Git e GitHub é prática **contínua e obrigatória** em todas as entregas.

---

## 📊 Progresso das Aulas

| Aula | Módulo | Conteúdo | Slides | Recap | Código | Desafio |
|:----:|:------:|----------|:------:|:-----:|:------:|:-------:|
| 01 | 1 · Introdução | Programação, sistemas, lógica, fluxogramas e Git | ✅ | [`recap-aula-01.md`](Aula1/recap-aula-01.md) | — | — |
| 02 | 2 · Ambiente | IDE, terminal, CLI e servidor local | ✅ | [`recap-aula-02.md`](Aula2/recap-aula-02.md) | ✅ | — |
| 03 | 3 · Fundamentos PHP | Saída de dados, variáveis, constantes e operadores | ✅ | [`recap-aula-03.md`](Aula3/recap-aula-03.md) | ✅ | — |
| 04 | 3 · Fundamentos PHP | Tipos e coerção, entrada de dados (`$_POST`, `$_GET`, `readline`) e condicionais | ✅ | [`recap-aula-04.md`](Aula4/recap-aula-04.md) | ✅ | — |
| 05 | 3 · Fundamentos PHP | Revisão (3.1–3.5) + introdução aos laços de repetição (3.6) — até o slide 10 | ✅ | [`recap-aula-05.md`](Aula5/recap-aula-05.md) | ✅ | — |
| 06 | 3 · Fundamentos PHP | Prática de 3.1 a 3.5 (ênfase em entrada de dados e condicionais) com 8 desafios | 🔁 | [`recap-aula-06.md`](Aula6/recap-aula-06.md) | ✅ | [`Desafio.md`](Aula6/Desafio.md) |
| 07 | 3 · Fundamentos PHP | Laços de repetição (3.6) na prática — `while`, `do-while`, `for` e `foreach` | 🔁 | [`recap-aula-07.md`](Aula7/recap-aula-07.md) | ✅ | — |
| 08 | 3 · Fundamentos PHP | Arrays (3.7), funções (3.8), strings (3.9), nativas (3.10), debugging (3.11), projeto (3.12) e getters/setters | ✅ | [`recap-aula-08.md`](Aula8/recap-aula-08.md) | ✅ | — |
| ⭐ | Engenharia de Software | **Aula extra** — antes de codar: processo de desenvolvimento de software | ✅ | [`recap-extra-processo-desenvolvimento.md`](Aula7/recap-extra-processo-desenvolvimento.md) | — | — |
| 09 | 3 · Fundamentos PHP | Funções com tipagem, `switch`, `readline()` e calculadora no terminal | 🔁 | [`recap-aula-09.md`](Aula9/recap-aula-09.md) | ✅ | — |
| 10 | 3 · Fundamentos PHP | **Encerramento do Módulo 3** — loja de bairro e RPG de texto | 🔁 | [`recap-aula-10.md`](Aula10/recap-aula-10.md) | — | [`Desafio.md`](Aula10/Desafio.md) |
| 11 | 3 · Fundamentos PHP | Sistema de notas: média ponderada, presença e validação (PHP CLI) | — | — | [`notas.php`](Aula11/notas.php) | — |
| 12 | 2 / 4 · Ambiente e BD | Banco de Dados e MySQL: conceitos iniciais + prática PHP | ✅ | — | [`index.php`](Aula12/index.php) | — |
| 13 | 4 · Banco de Dados | DDL e CRUD na Loja Byte — `INSERT`, `SELECT`, `UPDATE`, `DELETE`, transações | ✅ | [`recap-aula-13.md`](Aula13/recap-aula-13.md) | [`index.sql`](Aula13/index.sql) | [`desafio.md`](Aula13/desafio.md) |
| 14 | 4 · Banco de Dados | JOINs (INNER/LEFT/RIGHT) e agregações (`COUNT`, `SUM`, `AVG`, `MIN/MAX`, `GROUP BY`, `HAVING`) | ✅ | [`recap-aula-14.md`](Aula14/recap-aula-14.md) | [`index.sql`](Aula14/index.sql) | [`desafio.md`](Aula14/desafio.md) |
| 15 | 4 · Banco de Dados | Modelagem (MER, entidades, PK/FK) e consolidação de 4.3 a 4.6 | 🔁 | [`recap-aula-15.md`](Aula15/recap-aula-15.md) | [`index.sql`](Aula13/index.sql) | — |
| 16 | 4 · Banco de Dados | Consultas avançadas (subqueries, `EXISTS`, `EXPLAIN`), cenários e projeto `escola_sql` | ✅ | [`recap-aula-16.md`](Aula16/recap-aula-16.md) | [`index.sql`](Aula16/index.sql) | **[`Desafio.md`](Aula16/Desafio.md)** |
| 17 | 5 · Desenvolvimento Web | **Abertura do Módulo 5** — protocolo HTTP (ciclo de requisição e resposta, verbos, status codes, headers) e arquitetura back-end ↔ banco de dados | ✅ | [`recap-aula-17.md`](Aula17/recap-aula-17.md) | — | — |
| 18 | 5 · Desenvolvimento Web | Dados da requisição (`$_GET`, `$_POST`, `$_SERVER`), PDO (conexão segura, prepared statements, resultados e erros) e SQL Injection — prática: formulário HTML + `$_POST` | ✅ | [`recap-aula-18.md`](Aula18/recap-aula-18.md) | [`index.php`](Aula18/index.php) · [`index.html`](Aula18/index.html) | — |
| 19 | 5 · Desenvolvimento Web | Cookies, sessões (`session_start()`, `$_SESSION`), autenticação e segurança (hash de senhas, HTTPS, CSRF) — prática: mini sistema de cadastro e login | ✅ | [`recap-aula-19.md`](Aula19/recap-aula-19.md) | [`login/`](Aula19/login) · [`hotel/`](Aula19/hotel) | — |
| 20 | 5 · Desenvolvimento Web | **PDO + CRUD** — conexão segura (DSN `utf8mb4`, `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES`, `PDOException`), prepared statements e SQL Injection; `INSERT`/`SELECT`/`UPDATE`/`DELETE` no `produtos`; projeto web; atividade `padaria/` | ✅ | [`recap-aula-20.md`](Aula20/recap-aula-20.md) | [`padaria/`](Aula20/padaria) | [`Desafio.md`](Aula20/Desafio.md) |

> 🔁 = aula de **prática/revisão**: reaproveita slides de tópicos anteriores. ✅ = slides disponíveis
> na pasta da aula. O desafio extra da Aula 06 é o ["Cine PHP"](Aula6/Desafio.md). A **aula extra**
> de Engenharia de Software está em
> [`Aula7/recap-extra-processo-desenvolvimento.md`](Aula7/recap-extra-processo-desenvolvimento.md).

---

## 🏆 Desafios

| Desafio | Abrange | Entrega |
|---------|---------|---------|
| [Cine PHP](Aula6/Desafio.md) | Fundamentos PHP (3.1–3.5) | programa PHP integrando entrada, condicionais e laços |
| [Módulo 3](Aula10/Desafio.md) | Tudo do Módulo 3 (3.1–3.12) | dois programas PHP versionados no GitHub |
| [CRUD na Loja Byte](Aula13/desafio.md) | DDL, `INSERT`, `SELECT`, `UPDATE`, `DELETE` e transações | script `.sql` |
| [CRUD → decisões](Aula14/desafio.md) | CRUD + JOINs + agregações | script `.sql` |
| **[Módulo 4 — Biblioteca da Turma](Aula16/Desafio.md)** | **Tudo do Módulo 4 (4.1–4.9)** | projeto completo: MER, script `.sql`, relatórios e README |
| [Desafio da semana — PDO `produtos`](Aula20/Desafio.md) | Aula 20: PDO, CRUD, `LIKE`, edição, exclusão, validação, autorização e CSRF | projeto web PHP + MySQL com `conexao.php`, `index`, `novo`/`salvar`, `editar`/`atualizar`, `excluir` |

> O desafio do Módulo 4 (Aula 16) é a **entrega final do bloco de SQL**: do MER à otimização com
> `EXPLAIN`, passando por CRUD seguro, JOINs, agregações, subqueries e um projeto documentado.

> O deck do Módulo 5 traz, no slide 36, o **projeto prático do módulo** — um sistema de alunos com
> cadastro e listagem via PDO, login/logout com sessões e proteção contra CSRF. O
> **[desafio da semana da Aula 20](Aula20/Desafio.md)** cobre PDO + CRUD em `produtos`.

---

## 🔗 Referências Oficiais

Documentação de referência para aprofundar os temas de cada aula:

- **PHP** — <https://www.php.net/manual/pt_BR/>
- **MySQL** — <https://dev.mysql.com/doc/>
- **HTTP (MDN)** — <https://developer.mozilla.org/pt-BR/docs/Web/HTTP>
- **OWASP Cheat Sheet Series** — <https://cheatsheetseries.owasp.org/>
- **JavaScript (MDN)** — <https://developer.mozilla.org/pt-BR/docs/Web/JavaScript>
- **Laravel** — <https://laravel.com/docs>
- **Git** — <https://git-scm.com/doc>
- **Composer** — <https://getcomposer.org/doc/>

---

## 📄 Licença e Uso

Material de apoio da disciplina, de uso exclusivo dos alunos da turma 34. Os exemplos de
código foram escritos para fins didáticos e podem ser reutilizados livremente para
estudo.

---

<div align="center">

**Programação de Sistemas · Turma 34**
Feito com dedicação por [Luis Felipe Araujo Lima](https://www.linkedin.com/in/luis-felipe-304a96228/)
para a turma.

</div>
