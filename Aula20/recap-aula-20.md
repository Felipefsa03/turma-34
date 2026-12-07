# 📘 Recap da Aula 20 — PDO: do Zero ao CRUD (Conexão Segura e Consultas com Prepared Statements)

> **Tema da aula:** *PHP + PDO + MySQL — conectar uma aplicação PHP ao banco de dados e implementar um CRUD*
> **Slides trabalhados:** *1 a 20* (abertura, ambiente, conexão, `SELECT`, SQL Injection, prepared statements, CRUD, projeto web `produtos` e exercícios)
> **Módulo:** 5 · Desenvolvimento Web com PHP
> **Público-alvo:** iniciantes, quem faltou e quem quer revisar antes do próximo encontro.

**Objetivo:** sair dos dados em array e usar **persistência real**: abrir uma conexão **PDO** com o
MySQL, consultar e manipular registros com **prepared statements**, implementar o **CRUD** (`SELECT`,
`INSERT`, `UPDATE`, `DELETE`) e montar um **projeto web `produtos`** (listar, cadastrar, editar e
excluir) com **validação**, **proteção contra SQL Injection** e **escape de saída**.

> [!TIP]
> **Slides:** [`PHP_PDO_20_slides.pptx`](PHP_PDO_20_slides.pptx).
> **Desafio da semana:** [`Desafio.md`](Desafio.md).
> **Atividade prática da aula:** [`padaria/`](padaria/) (cadastro e login + pedido em sessão).
> O projeto `produtos` abaixo é o projeto web trabalhado nos slides 16 a 20.

---

## 🗺️ Mapa da Aula

| Slide | Tópico | O que você aprende |
|:-----:|--------|--------------------|
| 1–2 | [O que é PDO](#-o-que-é-pdo) | interface padronizada; drivers; PDO não é banco nem ORM |
| 3 | [Prepare o ambiente](#-prepare-o-ambiente) | PHP 8+, MySQL, `pdo_mysql`, servidor local |
| 4–5 | [Banco, tabela e dados de teste](#-banco-tabela-e-dados-de-teste) | `loja_pdo`.`produtos` + `INSERT` |
| 6 | [Conexão segura](#-conexão-segura) | DSN, credenciais, opções e `conexao.php` |
| 7 | [Erros e tratamento](#-erros-e-tratamento) | `PDOException`, `error_log`, resposta genérica |
| 8–9 | [Consultar e receber resultados](#-consultar-e-receber-resultados) | `query()`, `fetch()`, `fetchAll()`, `FETCH_ASSOC`, `FETCH_OBJ` |
| 10–11 | [SQL Injection e prepared statements](#-sql-injection-e-prepared-statements) | `prepare()` + `execute()`, validação, marcadores |
| 12–15 | [CRUD](#-crud-as-quatro-operações) | `INSERT`, `SELECT`, `UPDATE`, `DELETE`, `lastInsertId()`, `rowCount()`, `WHERE` |
| 16–19 | [Projeto web `produtos`](#-projeto-web-produtos) | `index.php`, `novo.php`, `salvar.php`, `editar.php`, `atualizar.php`, `excluir.php`, `htmlspecialchars` |
| 20 | [Atividades](#-atividades) | exercícios: cadastrar, editar, excluir, buscar com `LIKE`, testar inválidos |

---

## 🧩 O que é PDO

**PDO** (*PHP Data Objects*) é a camada padrão do PHP para acessar **bancos de dados relacionais**:
uma **API comum** para vários bancos, com um **driver** específico para cada um.

- PDO **não é um banco de dados** — ele conversa com o banco que você já tem.
- PDO **não é um ORM** — você escreve o SQL; o PDO cuida da conexão, da parametrização, dos erros e
  dos resultados.
- **Drivers:** `pdo_mysql` (MySQL/MariaDB), `pdo_pgsql` (PostgreSQL), `pdo_sqlite` (SQLite),
  SQL Server, Oracle e outros. Sem o driver, não há conexão com aquele banco.
- **Prepared statements** ajudam a evitar **SQL Injection**.
- **Transações**, **exceções** e **modos de retorno** (`FETCH_ASSOC`, `FETCH_OBJ`, …) prontos.

Conferir o que está instalado:

```bash
php -v                 # PHP 8+
php --ri pdo_mysql     # verifica o driver
php -m                 # lista os módulos carregados
```

---

## 🛠️ Prepare o ambiente

| Requisito | Para quê |
|-----------|----------|
| **PHP 8+** | com extensão `PDO` e driver `pdo_mysql` habilitados |
| **MySQL** | iniciado (XAMPP, Laragon, MySQL Server, Docker…); usuário e senha de teste |
| **Servidor local** | na pasta do projeto: `php -S localhost:8000` |
| **Navegador** | `http://localhost:8000` |

No XAMPP local, o usuário costuma ser `root` (sem senha); em outros ambientes, use uma conta com
**privilégios mínimos**. As credenciais reais **nunca** entram no repositório.

---

## 🗄️ Banco, tabela e dados de teste

```sql
-- Slide 4
CREATE DATABASE loja_pdo
    CHARACTER SET utf8mb4;

USE loja_pdo;

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,   -- chave primária: identifica cada registro
    nome VARCHAR(100) NOT NULL,          -- texto de até 100 caracteres
    preco DECIMAL(10,2) NOT NULL         -- valor monetário exato
);
```

| Coluna | Tipo | O que guarda |
|--------|------|--------------|
| `id` | `INT AUTO_INCREMENT PRIMARY KEY` | número único gerado pelo MySQL |
| `nome` | `VARCHAR(100) NOT NULL` | nome do produto |
| `preco` | `DECIMAL(10,2) NOT NULL` | preço com 2 casas decimais |

```sql
-- Slide 5
INSERT INTO produtos (nome, preco)
VALUES ('Mouse', 49.90),
       ('Teclado', 129.90);

SELECT * FROM produtos;
```

---

## 🔌 Conexão segura

O arquivo compartilhado da aula se chama **`conexao.php`**:

```php
<?php
// conexao.php
$dsn = 'mysql:host=localhost;dbname=loja_pdo;charset=utf8mb4';
$pdo = new PDO($dsn, getenv('DB_USER'),
getenv('DB_PASS'), [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
PDO::ATTR_EMULATE_PREPARES => false
]);
```

| Opção | O que faz |
|-------|-----------|
| **DSN** (`mysql:host=...;dbname=...;charset=utf8mb4`) | informa o driver, o servidor, o banco e o **charset** (`utf8mb4` guarda acentos e emojis) |
| **Credenciais por `getenv('DB_USER')` / `getenv('DB_PASS')`** | usuário e senha vêm do ambiente, **fora do código** versionado |
| `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` | um erro no banco lança **`PDOException`**, em vez de falhar em silêncio. **No PHP 8.0+ é o padrão**, mas é bom declarar |
| `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` | por padrão cada linha volta como **array associativo** (`$p['nome']`) |
| `PDO::ATTR_EMULATE_PREPARES => false` | o banco prepara a consulta de verdade, em vez de o PDO simular a preparação |

### Exemplo rápido de conexão segura

```php
$dsn = 'mysql:host=127.0.0.1;dbname=seu_banco;charset=utf8mb4';
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, 'usuario', 'senha', $options);
} catch (PDOException $e) {
    throw new PDOException($e->getMessage(), (int)$e->getCode());
}
```

É a mesma receita, com `host=127.0.0.1`. Análise, ponto a ponto:

1. `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` — qualquer falha vira **exceção `PDOException`**.
2. `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` — `fetch()`/`fetchAll()` devolvem arrays por nome.
3. `PDO::ATTR_EMULATE_PREPARES => false` — **prepared statements reais** no servidor.
4. `mysql:host=...;dbname=...;charset=utf8mb4` — **DSN** correta + **charset**. Nunca concatene valores na SQL.
5. `try { ... } catch (PDOException $e) { ... }` — trate falha de conexão e de consulta.

> [!WARNING]
> **Sobre o `catch`.** `throw new PDOException(...)` novamente precisa informar `$message`, `$code`, e
> `(int)` em volta do `getCode()` só evita que um código que não é inteiro cause `TypeError`.
> **Mas:** em `PDOException`, `getCode()` costuma devolver um **código `SQLSTATE`/do driver** (uma
> `string`, por exemplo `23000`, `42S02`, `HY000`), e converter com `(int)` pode torná-lo `0`, `42`
> etc. Simples e fiel: `throw $e;`. Ou **envelope** com `throw new RuntimeException('mensagem', 0, $e);`
> (terceiro parâmetro `$previous`).
>
> **Produção:** não exponha `$e->getMessage()` ao usuário; ele pode revelar servidor, tabelas e
> usuários. Registre com `error_log(...)`, responda mensagem genérica e `http_response_code(500);`.
> Credenciais: variáveis de ambiente ou arquivo **fora** da pasta pública, **nunca** no Git.

---

## ⚠️ Erros e tratamento

O `teste.php` da aula verifica a conexão:

```php
<?php
try {
    require __DIR__ . '/conexao.php';
    echo 'Conexão realizada!';
} catch (PDOException $e) {
    error_log($e->getMessage());   // log protegido
    http_response_code(500);
    echo 'Falha na conexão.';      // resposta genérica
}
```

| Conceito | Prática |
|----------|---------|
| **Capturar** | `catch (PDOException $e)` — `$e->getMessage()`, `$e->getCode()`, `$e->errorInfo` |
| **Informação** | `errorInfo`: `[0] => SQLSTATE`, `[1] => código do driver`, `[2] => mensagem` |
| **Registrar** | logs protegidos; nunca registre credenciais ou dados sensíveis |
| **Responder** | não mostre stack traces nem detalhes internos |
| **`$pdo->errorInfo()`** | mesmas informações para a última operação de `$pdo` |

```php
try {
    $stmt->execute($params);
} catch (PDOException $e) {
    error_log('Falha no banco: ' . $e->getMessage());
    http_response_code(500);
    echo 'Erro interno';
}
```

---

## 📤 Consultar e receber resultados

### `query()` — SQL fixo, sem entrada externa

```php
require 'conexao.php';

$stmt = $pdo->query('SELECT * FROM produtos');   // SQL escrito por você
$produtos = $stmt->fetchAll();                    // todas as linhas

foreach ($produtos as $produto) {
    echo $produto['nome'];
}
```

Só use `query()` quando **não há valor externo** na consulta. `query()` devolve um `PDOStatement`
(ou `false`, quando `ERRMODE_EXCEPTION` não está ativo e há erro); com `ERRMODE_EXCEPTION`, um erro
SQL lança exceção.

### `fetch()` × `fetchAll()`

| Recurso | Devolve |
|---------|---------|
| `fetch()` | **a próxima linha** ou `false` quando não há mais resultados |
| `fetchAll()` | **todas** as linhas restantes; para conjuntos grandes, prefira percorrer com `fetch()` |
| `fetchColumn()` | o valor de **uma coluna** da próxima linha (ex.: `COUNT(*)`) |

```php
$produto = $stmt->fetch();          // um registro ou false
if ($produto === false) {           // não encontrado
    http_response_code(404);
    exit;
}

// listar em HTML:
$produtos = $stmt->fetchAll();
?>
<ul>
<?php foreach ($produtos as $p): ?>
    <li><?= htmlspecialchars($p['nome']) ?></li>
<?php endforeach; ?>
</ul>
```

### Modos de busca (*fetch modes*)

```php
$aluno = $stmt->fetch(PDO::FETCH_ASSOC);   // ['id' => 1, 'nome' => 'Ana']
$aluno = $stmt->fetch(PDO::FETCH_OBJ);     // $aluno->nome   (stdClass)
$aluno = $stmt->fetch(PDO::FETCH_BOTH);    // chaves numéricas + nomes
$alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// padrão da conexão:
// PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
// ou por statement:
// $stmt->setFetchMode(PDO::FETCH_ASSOC);
```

- Com `FETCH_ASSOC`, leia `$p['nome']`; com `FETCH_OBJ`, `$p->nome`. `FETCH_BOTH` (padrão histórico)
  duplica cada valor com chave numérica e com nome. Outros modos: `FETCH_COLUMN`, `FETCH_KEY_PAIR`,
  `FETCH_CLASS`, `FETCH_INTO`. **Não se esqueça do `=== false`** antes de usar a linha.

```php
$total = (int) $pdo->query('SELECT COUNT(*) FROM produtos')->fetchColumn();
```

---

## 🛡️ SQL Injection e prepared statements

**SQL Injection** acontece quando **dados externos alteram a estrutura de uma consulta SQL**. Por
isso a regra da aula é curta: **nunca concatene valores recebidos do usuário no comando SQL.**

```php
// ERRADO — NÃO utilizar
$id = $_GET['id'];
$sql = "SELECT * FROM produtos WHERE id = $id";
// o valor vira parte da consulta; uma entrada maliciosa muda o que o SQL faz
```

```php
// CORRETO
$stmt = $pdo->prepare(
    'SELECT * FROM produtos WHERE id = :id'
);
$stmt->execute(['id' => $id]);
// SQL e dados separados → o valor não altera a estrutura da consulta
```

### Prepared statements na prática

```php
// 1. Validar
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);   // inteiro ou false/null

if (!$id || $id < 1) {          // ID inteiro positivo
    http_response_code(400);
    exit;
}

// 2. Preparar
$stmt = $pdo->prepare(
    'SELECT * FROM produtos WHERE id = :id'
);

// 3. Executar
$stmt->execute(['id' => $id]);

// 4. Ler
$produto = $stmt->fetch();      // registro ou false
```

| Etapa | O que acontece |
|:-----:|----------------|
| **Validar** | tipo, formato e autorização da entrada (ex.: ID inteiro positivo) |
| **Preparar** | SQL com marcadores **`:nome`** ou **`?`** no lugar dos valores |
| **Executar** | os valores viajam **à parte** com `execute()` e são tratados só como **dados** |
| **Ler** | `fetch()`/`fetchAll()`, conferindo o `false` |

**Marcadores `:nome` ou `?`:**

```php
// named
$stmt = $pdo->prepare('SELECT * FROM produtos WHERE nome = :nome AND preco < :max');
$stmt->execute(['nome' => $nome, 'max' => 50]);      // as chaves não levam o ":" 

// positional
$stmt = $pdo->prepare('SELECT * FROM produtos WHERE nome = ? AND preco < ?');
$stmt->execute([$nome, 50]);
```

- Não misture `?` e `:nome` na mesma consulta; as chaves do array podem vir com ou sem `:`.
- `bindValue()` / `bindParam()` definem parâmetros antes do `execute()`, com tipo opcional
  (`PDO::PARAM_INT`, `PDO::PARAM_STR`...); `execute(array)` resolve a maioria dos casos.
- **Validação não substitui parametrização** — use as duas. `addslashes()`/escaping manual **não**
  é a defesa correta.
- Parâmetros representam **valores**, nunca nomes de tabelas ou de colunas nem direções de `ORDER
  BY`. O que muda é *qual* coluna é ordenada → escolha a partir de uma **lista permitida**.

**Busca por nome com `LIKE`:**

```php
$stmt = $pdo->prepare('SELECT * FROM produtos WHERE nome LIKE ? ORDER BY id');
$stmt->execute(['%' . $termo . '%']);      // os % vão dentro do valor; o valor viaja à parte
```

(Os `%`/`_` dentro do próprio `$termo` ainda funcionam como curingas do `LIKE`; para tratá-los como
texto, use `LIKE ? ESCAPE '!'` e escape-os antes. A sensibilidade a maiúsculas/minúsculas e acentos
depende do **collation** da coluna.)

---

## 💾 CRUD: as quatro operações

| Operação | Comando SQL | Na loja |
|:--------:|-------------|---------|
| **C**reate | `INSERT INTO` | cadastrar Mouse |
| **R**ead | `SELECT` | listar produtos |
| **U**pdate | `UPDATE` | alterar preço |
| **D**elete | `DELETE FROM` | excluir produto |

Toda consulta com **valor que veio de fora** usa `prepare()` + `execute()`.

### Create — `INSERT`

```php
$stmt = $pdo->prepare(
    'INSERT INTO produtos (nome, preco)
     VALUES (:nome, :preco)'
);
$stmt->execute([
    'nome'  => 'Monitor',
    'preco' => '899.90',
]);

$id = $pdo->lastInsertId();      // ID gerado pelo MySQL
```

- `lastInsertId()` devolve (no PDO) uma **string**; `(int)$pdo->lastInsertId()` converte.
- Preencha **as colunas explicitamente** (não `INSERT INTO produtos VALUES (...)` sem lista).
- `id` (AUTO_INCREMENT) não precisa ser informado; o banco gera.

### Read — `SELECT`

```php
// todos, em ordem
$produtos = $pdo->query('SELECT * FROM produtos ORDER BY id')->fetchAll();

// um produto por ID
$stmt = $pdo->prepare('SELECT id, nome, preco FROM produtos WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$produto = $stmt->fetch();

if ($produto === false) { /* não encontrado */ }

// peça só as colunas necessárias, filtre cedo com WHERE, ordene com ORDER BY
```

### Update — `UPDATE`

```php
$stmt = $pdo->prepare(
    'UPDATE produtos SET preco = :preco
     WHERE id = :id'
);
$stmt->execute([
    'preco' => '59.90',
    'id'    => 1,
]);

$alteradas = $stmt->rowCount();   // linhas afetadas/alteradas
```

> [!DANGER]
> **Sem `WHERE`, todas as linhas podem mudar.** `UPDATE produtos SET preco = 59.90;` atualiza a
> tabela inteira. Antes de alterar, teste um `SELECT` com o **mesmo `WHERE`**. `ORDER BY` ordena e
> `GROUP BY` agrupa; **quem filtra é o `WHERE`.**

**Número de linhas:** no MySQL, `rowCount()` depois de `UPDATE` conta as linhas **de fato
alteradas** — setar uma coluna com o valor que ela já tinha **não conta**. Se precisa saber apenas
se a linha existe, faça um `SELECT` com o mesmo `WHERE`.

### Delete — `DELETE FROM`

```php
$stmt = $pdo->prepare(
    'DELETE FROM produtos WHERE id = :id'
);
$stmt->execute(['id' => 2]);

echo $stmt->rowCount();           // linhas removidas
```

- **Sempre com `WHERE`.** `DELETE FROM produtos;` **esvazia a tabela**. `DELETE FROM produtos
  WHERE id = :id;` remove só um registro.
- `rowCount() === 0` não é erro: nada correspondeu ao `WHERE`.
- Na aplicação web, **`DELETE` só por `POST`, nunca por link `GET`** (navegadores e robôs abrem
  links sozinhos). Proteja a ação com **autorização** e **CSRF** (aula 19) e confirme quando for
  irreversível.

### `query()`, `exec()`, `prepare() + execute()`

| Método | Para quê | Entrada externa? |
|--------|----------|------------------|
| `query($sql)` | consulta que **retorna resultados** (ou já está totalmente escrita) | **não** pode conter valor externo |
| `exec($sql)` | comando que **não retorna linhas** (`CREATE TABLE`, `INSERT` fixo…); devolve nº de afetadas | **não** pode conter valor externo |
| `prepare()` + `execute()` | qualquer consulta com **valores**, sobretudo dados de usuário; retorna `PDOStatement` | **sim** — é o caminho certo |

**Transações** (quando várias operações precisam ser atômicas — uma falha desfaz as outras; vistas
na Aula 13):

```php
try {
    $pdo->beginTransaction();

    // vários INSERT / UPDATE / DELETE...

    $pdo->commit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Transação desfeita: ' . $e->getMessage());
    throw $e;   // ou responder mensagem genérica
}
```

---

## 🌐 Projeto web `produtos`

A partir da slide 16, o projeto é um **CRUD web** da tabela `produtos`. Arquivos:

```text
conexao.php       ← conexão PDO compartilhada
index.php         ← lista os produtos + link "Novo produto" + Editar / Excluir
novo.php          ← formulário para cadastrar
salvar.php        ← valida + INSERT + redireciona
editar.php        ← busca por id + formulário preenchido
atualizar.php     ← revalida + UPDATE + redireciona
excluir.php       ← recebe POST + DELETE + redireciona
```

**Fluxo:**

```text
index.php
  │
  ├── novo.php ──────────────▶ salvar.php ────────────┐
  │     formulário POST         valida + INSERT       │
  │                                                    │
  ├── editar.php?id=N ────────▶ atualizar.php ────────┤
  │     formulário POST          revalida + UPDATE     │
  │                                                    │
  └── (formulário POST na linha N) ▶ excluir.php ─────┤
        recebe POST + id             DELETE            │
                                                       ▼
                                          header('Location: index.php'); exit;
```

### `novo.php` + `salvar.php`

```html
<!-- novo.php -->
<form method="post" action="salvar.php">
    <input name="nome" required maxlength="100">
    <input name="preco" type="number" min="0" step="0.01" required>
    <button>Salvar</button>
</form>
```

```php
<?php
// salvar.php
require 'conexao.php';

$nome  = trim($_POST['nome'] ?? '');
$preco = $_POST['preco'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || $nome === ''
    || mb_strlen($nome) > 100
    || !preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $preco)) {
    http_response_code(400);
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO produtos (nome, preco)
     VALUES (?, ?)'
);
$stmt->execute([$nome, $preco]);

header('Location: index.php');
exit;
```

Validação: **nome** obrigatório e até 100 caracteres; **preço** numérico com até 8 dígitos inteiros
e 2 casas decimais; **preço negativo é rejeitado**; **método** `POST`. Como o `INSERT` é
parametrizado, não há SQL Injection. (`$_POST['nome'] ?? ''` evita o aviso de chave inexistente,
mas `trim()` em um array causa `TypeError`; a versão acima reproduz o slide. Em produção, rejeite
`nome[]` conferindo `is_string($_POST['nome'] ?? null)` **antes** do `trim`, e `is_string` no
`preco` antes do `preg_match`.) `header(Location)` + `exit` (**PRG**: *Post /
Redirect / Get*) evita reenvio duplicado no F5; `htmlspecialchars()` é para **saída HTML**, não
substitui a validação.

### `editar.php` + `atualizar.php`

```php
// editar.php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit; }

$stmt = $pdo->prepare('SELECT * FROM produtos WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$produto = $stmt->fetch();

if ($produto === false) { http_response_code(404); exit; }   // ID inexistente

// formulário com value="<?= htmlspecialchars($produto['nome']) ?>" etc.,
// enviando id (hidden) + nome + preco por POST para atualizar.php
```

```php
// atualizar.php
require 'conexao.php';

$id    = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome  = trim(is_string($_POST['nome'] ?? null) ? $_POST['nome'] : '');
$preco = $_POST['preco'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || !$id || $id < 1
    || $nome === '' || mb_strlen($nome) > 100
    || !is_string($preco)
    || !preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $preco)) {
    http_response_code(400);
    exit;
}

// Conferir se o id existe antes (SELECT) e verificar permissão se houver login.
$stmt = $pdo->prepare('UPDATE produtos SET nome = :nome, preco = :preco WHERE id = :id');
$stmt->execute(['nome' => $nome, 'preco' => $preco, 'id' => $id]);

header('Location: index.php');
exit;
```

### `excluir.php`

```php
// excluir.php — só POST; nunca um link GET
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit; }

// (1) sessão + autorização: quem pode excluir?
// (2) CSRF: token da sessão + campo oculto no formulário (aula 19),
//     verificar com hash_equals(...) antes de executar.
// (3) confirmar se é irreversível.

$stmt = $pdo->prepare('DELETE FROM produtos WHERE id = :id');   // WHERE obrigatório
$stmt->execute(['id' => $id]);

// $stmt->rowCount() === 1  → excluído ;  === 0  → id inexistente

header('Location: index.php');
exit;
```

**O formulário da linha** (por produto) é `<form method="post" action="excluir.php"><input type="hidden"
name="id" value="..."><button>Excluir</button></form>` — com campo `csrf` quando houver proteção.

### `index.php` — listagem completa

```php
<?php
require 'conexao.php';

$produtos = $pdo->query(
    'SELECT * FROM produtos ORDER BY id'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<body>
    <h1>Produtos</h1>
    <p><a href="novo.php">+ Novo produto</a></p>

    <table border="1">
        <tr><th>ID</th><th>Produto</th><th>Preço</th><th>Ações</th></tr>
        <?php foreach ($produtos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['nome']) ?></td>
                <td>R$ <?= htmlspecialchars($p['preco']) ?></td>
                <td>
                    <a href="editar.php?id=<?= $p['id'] ?>">Editar</a>
                    ...
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
```

`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` para **nome**, **preço**, atributos `value`, `href`,
etc. Dados vindos do banco podem ter vindo de usuários: **escape na saída**. (Versão simplificada
dos slides usa `htmlspecialchars($p['nome'])`.)

### Busca por nome (extra dos exercícios)

```php
$termo = trim(is_string($_GET['q'] ?? '') ? $_GET['q'] : '');

if ($termo === '') {
    $produtos = $pdo->query('SELECT * FROM produtos ORDER BY id')->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT * FROM produtos WHERE nome LIKE ? ORDER BY id');
    $stmt->execute(['%' . $termo . '%']);
    $produtos = $stmt->fetchAll();
}
```

---

## 🧪 Atividades

**Exercícios dos slides (slide 20):**

1. **Cadastre três produtos** pelo formulário.
2. **Crie a tela de edição** e o **botão de exclusão via `POST`.**
3. **Implemente busca por nome** com `LIKE` e **parâmetros**.
4. **Teste:** nome vazio, preço negativo e **ID inexistente.**

**Testes extras recomendados:**

- nome com `' OR '1'='1`, `'); DROP TABLE produtos; --`, `<script>alert(1)</script>`, acentos e
  emojis; preço `abc`, `1.234`, `-1`, `1e4`; `id=abc`, `id=-3`, `id=999999`, `id=1 OR 1=1`;
  `GET` em `excluir.php`; `POST` sem permissão/CSRF; `UPDATE`/`DELETE` **sem `WHERE`**;
  `SELECT` que devolve `false`; erro de conexão (senha errada, banco inexistente); mensagem de
  erro que não revela detalhes.

**Checkpoint rápido:** qual método usar para uma `SELECT` sem valores externos? → `query()`. Para
uma `SELECT` com `id`? → `prepare()` + `execute()`. Para criar registro? → `prepare(INSERT)` +
`execute()`, `lastInsertId()`. Para excluir com confirmação? → `POST`, `WHERE`, autorização, CSRF.

**Atividade da pasta [`padaria/`](padaria/):** aplica o que a Aula 19 começou — cadastro e login
com `password_hash()`/`password_verify()`, sessão e pedido no cardápio. O **desafio da semana**
integra tudo sobre PDO + MySQL em [`Desafio.md`](Desafio.md).

---

## 🧠 Teste seu conhecimento

1. PDO é um banco de dados? E um ORM? O que o PDO realmente é?
2. Qual é o driver necessário para MySQL? Como verificar se está habilitado?
3. O que vai no DSN? Qual é a importância de `charset=utf8mb4`?
4. O que fazem `ERRMODE_EXCEPTION`, `FETCH_ASSOC` e `EMULATE_PREPARES => false`?
5. O que é `PDOException` e onde você a captura?
6. Credenciais devem ficar hardcoded no código? O que usar no lugar?
7. Por que `query()` não pode ser usado com valores vindos do usuário?
8. Qual é a diferença entre `query()`, `exec()` e `prepare()` + `execute()`?
9. O que são *prepared statements* e como `:nome` / `?` funcionam?
10. Por que `SQL Injection` é evitada, e o que validação **não** substitui?
11. Parâmetros podem representar nomes de tabelas e colunas? O que usar para coluna de `ORDER BY`?
12. `fetch()` × `fetchAll()`: o que cada uma devolve quando não há resultados?
13. `FETCH_ASSOC` × `FETCH_OBJ`: como você lê cada campo?
14. No `CREATE`, qual função traz o ID gerado? `lastInsertId()` devolve `int` ou `string`?
15. Quais são os quatro comandos do CRUD e seus `INSERT`, `SELECT`, `UPDATE`, `DELETE`?
16. Por que `UPDATE` e `DELETE` exigem `WHERE`?
17. O que `rowCount()` informa? Qual nuance existe no `UPDATE` no MySQL?
18. Por que `DELETE` só pode ser feito por `POST` na web? Que proteções somar (autorização, CSRF)?
19. Onde vai a saída `htmlspecialchars()`, e ela substitui consulta parametrizada?
20. Que validações o `salvar.php` faz no `nome` e no `preco`?

<details>
<summary>🔎 Clique para ver as respostas</summary>

1. Não e não. **PDO** é uma **API padronizada** para acessar bancos; ele precisa de um **driver** e **não** escreve SQL nem mapeia objetos como um ORM.
2. **`pdo_mysql`.** `php --ri pdo_mysql` ou `php -m` confirmam. `pdo_pgsql`, `pdo_sqlite` etc. são para outros bancos.
3. Driver, host, banco, charset (e porta etc.); ex. `mysql:host=localhost;dbname=loja_pdo;charset=utf8mb4`. **`utf8mb4`** permite acentos e emojis; sem charset, o transporte pode corromper caracteres.
4. `ERRMODE_EXCEPTION`: erros viram **`PDOException`**. `FETCH_ASSOC`: linhas como arrays `'coluna' => valor`. `EMULATE_PREPARES => false`: prepared statements **reais**, não simulados.
5. A exceção lançada por falhas do PDO (conexão, SQL, execução); `catch (PDOException $e)` + `error_log`. No PHP 8.0+ `ERRMODE_EXCEPTION` já é o padrão, mas declarar não atrapalha.
6. Não. **Variáveis de ambiente** (`getenv`), arquivo `.env`/config **fora da pasta pública** e **fora do Git**; conta com privilégios mínimos. Nunca commitar senhas.
7. Porque `query()` recebe o SQL já montado; um valor externo pode mudar a estrutura da consulta (**SQL Injection**). Valores externos → `prepare()` + `execute()`.
8. `query()`: roda consulta que devolve resultado, só SQL fixo. `exec()`: roda comando sem linhas de retorno, devolve contagem, só SQL fixo. `prepare()` + `execute()`: parametrizada; valores à parte; devolve `PDOStatement`.
9. A instrução é preparada com **marcadores** (`:nome`, `:id`, `?`); os valores são enviados separadamente em `execute([...])`, tratados só como **dados**. `:nome` = nomeado (chaves com o nome); `?` = posicional (ordem); não misturar.
10. Porque valor parametrizado nunca vira sintaxe SQL. **Não** substitui validação de tipo/formato/autorização. Parâmetros **não** servem para valor + estrutura.
11. Não. Nomes de tabelas/colunas e `ORDER BY` **não** são valores; escolha a partir de uma **lista permitida** (`in_array(..., [...], true)`).
12. `fetch()` → **uma** linha ou **`false`**; `fetchAll()` → **array vazio** se não houver linhas.
13. `FETCH_ASSOC`: `$p['nome']`. `FETCH_OBJ`: `$p->nome`.
14. `PDO::lastInsertId()`. Retorna **string**; converta com `(int)` se precisar de inteiro.
15. **Create** (`INSERT INTO`), **Read** (`SELECT`), **Update** (`UPDATE`), **Delete** (`DELETE FROM`).
16. Sem `WHERE`, `UPDATE` atualiza **todas** as linhas e `DELETE` esvazia a tabela. Antes, teste `SELECT` com o mesmo `WHERE`.
17. Número de linhas afetadas/alteradas/removidas. No MySQL, `UPDATE` conta apenas linhas que **mudaram** de valor; `0` pode significar "não existe" ou "nada mudou"; `SELECT` confirma.
18. Porque `GET` pode ser acionado por links, cache, prefetch, robots, engano. Somar verificação de **método**, **autenticação**, **autorização** e token **CSRF**.
19. **Na saída HTML** (conteúdo, atributos, URLs...) contra **XSS**; `htmlspecialchars`. Ele **não** substitui `prepare()` + `execute()` na entrada do banco.
20. `nome`: obrigatório, não só espaços, `mb_strlen <= 100`. `preco`: numérico válido no formato do exemplo (`/^\d{1,8}(\.\d{1,2})?$/D`), **não negativo**. (Mais estrito: `FILTER_VALIDATE_FLOAT` + `min_range` e teto.)

</details>

---

## 🗺️ Checklist de Estudos

- [ ] Explicar o que é PDO, drivers, prepared statements e por que **não** é ORM
- [ ] Instalar/conferir PHP 8+, MySQL e `pdo_mysql`
- [ ] Criar `loja_pdo`, `produtos`, inserir dados de teste
- [ ] Montar `conexao.php` com DSN `utf8mb4`, `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES=false`
- [ ] Ler credenciais de variáveis de ambiente; nada sensível no Git
- [ ] Consultar com `query()` (SQL fixo) e `fetch()` / `fetchAll()`
- [ ] Usar `FETCH_ASSOC`, `FETCH_OBJ`, `fetchColumn()` e verificar `false`
- [ ] Escrever `INSERT`, `SELECT`, `UPDATE`, `DELETE` parametrizados
- [ ] Usar `:nome` / `?`, `execute(array)`, `bindValue()` quando precisar
- [ ] Usar `lastInsertId()`, `rowCount()`; `WHERE` em `UPDATE`/`DELETE`
- [ ] Comparar `query()` × `exec()` × `prepare() + execute()`
- [ ] Reconhecer SQL por concatenação como antipadrão; reescrever com marcadores
- [ ] Escolher identificadores dinâmicos por lista permitida
- [ ] Validar entrada (`trim`, `is_string`, `filter_input`, `preg_match`, `mb_strlen`, tipo e autorização)
- [ ] Capturar `PDOException`, registrar log protegido, responder mensagem genérica
- [ ] Montar `produtos`: `index`, `novo` + `salvar`, `editar` + `atualizar`, `excluir`
- [ ] Redirecionar com `header('Location: ...'); exit;`; `POST` + CSRF + permissão para alterações
- [ ] Escapar saída HTML com `htmlspecialchars`
- [ ] Busca `LIKE` com `%...%` **parametrizado**
- [ ] (Bônus) Transações `beginTransaction` / `commit` / `rollBack`

---

## 🔗 Links Úteis

### Documentação Oficial (PHP.net)

- [Manual Principal do PDO](https://www.php.net/manual/pt_BR/book.pdo.php) — visão geral da extensão, drivers suportados (MySQL, PostgreSQL, SQLite, SQL Server, etc.) e constantes pré-definidas.
- [A Classe `PDO`](https://www.php.net/manual/pt_BR/class.pdo.php) — referência direta dos métodos principais como `prepare()`, `query()`, `exec()`, `beginTransaction()` e `lastInsertId()`.
- [Gerenciamento de Conexões](https://www.php.net/manual/pt_BR/pdo.connections.php) — exemplos de strings DSN, passagem de opções no construtor e captura de erros via `PDOException`.
- [`PDOStatement::execute()`](https://www.php.net/manual/pt_BR/pdostatement.execute.php) · [`PDOStatement::fetch()`](https://www.php.net/manual/pt_BR/pdostatement.fetch.php) · [`PDOStatement::fetchAll()`](https://www.php.net/manual/pt_BR/pdostatement.fetchall.php) · [`PDOStatement::fetchColumn()`](https://www.php.net/manual/pt_BR/pdostatement.fetchcolumn.php)
- [Prepared statements e procedimentos armazenados](https://www.php.net/manual/pt_BR/pdo.prepared-statements.php) · [Erros e tratamento de erros](https://www.php.net/manual/pt_BR/pdo.error-handling.php)
- [`PDO::lastInsertId()`](https://www.php.net/manual/pt_BR/pdo.lastinsertid.php) · [`PDO::query()`](https://www.php.net/manual/pt_BR/pdo.query.php) · [`PDO::exec()`](https://www.php.net/manual/pt_BR/pdo.exec.php) · [`PDO::beginTransaction()`](https://www.php.net/manual/pt_BR/pdo.begintransaction.php) · [`PDOException`](https://www.php.net/manual/pt_BR/class.pdoexception.php)
- [Injeção de SQL (Security)](https://www.php.net/manual/pt_BR/security.database.sql-injection.php) · [`htmlspecialchars()`](https://www.php.net/manual/pt_BR/function.htmlspecialchars.php) · [`filter_input()`](https://www.php.net/manual/pt_BR/function.filter-input.php)

### Guias Práticos e Boas Práticas

- [Treating PHP Delusions — PDO Tutorial](https://phpdelusions.net/pdo) *(em inglês)* — considerado a referência mais completa da comunidade sobre como usar PDO com segurança, cobrindo **Prepared Statements**, modos de busca (`FETCH_ASSOC`, `FETCH_OBJ`), tratamento de exceções e prevenção contra **SQL Injection**.
- [PDO & Prepared Statements Snippets](https://gist.github.com/bradtraversy/147443539b7e1afafa17e6392f072720) *(em inglês)* — **exemplos práticos de PDO**; snippets prontos e seguros para operações comuns como `SELECT`, `INSERT`, `UPDATE`, `DELETE` e conexão com MySQL.
- [PDO · Introdução a linguagem PHP](https://alefesouza.github.io/php-tutorial/database/pdo.html) *(em português)* — **tutorial introdutório de PDO**: guia direto ao ponto para configurar a primeira conexão com bancos de dados locais (inclusive XAMPP) e fazer CRUD.
- [OWASP — SQL Injection Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html) · [OWASP — Query Parameterization Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Query_Parameterization_Cheat_Sheet.html) · [OWASP — XSS Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html) · [OWASP — CSRF Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)

### Vídeos úteis

- [57 · PDO: conexão e prepared statements | PHP do Zero ao Avançado](https://www.youtube.com/watch?v=GX9hKJDc454)
- [Curso de PHP - Aula 07: Conectando PHP ao Banco de Dados com PDO (Seguro e Moderno)](https://www.youtube.com/watch?v=cAktfd5BzYA)
- [CRUD com PHP PDO e MySQL 2026](https://www.youtube.com/watch?v=i6xnGe_pcOQ)
- [Playlist: PHP Data Objects (PDO)](https://www.youtube.com/playlist?list=PLfdtiltiRHWHkDwEoZ29Q9FKtWVjA46HC)

---

## 💡 Dicas de ouro

> **`prepare()` + `execute()`.** Instrução de um lado, valores do outro — sempre que houver entrada externa.

> **`query()` só para SQL fixo.** Nenhum valor de usuário na string.

> **`FETCH_ASSOC` + verificação.** `$p['nome']`, e `if ($p === false)`.

> **`WHERE` é o cinto de segurança.** Em `UPDATE` e `DELETE`, teste o `SELECT` com o mesmo `WHERE` primeiro.

> **`DELETE` por `POST`, com autorização e CSRF.** Nunca um link `GET` que remove.

> **Validação + parametrização + escape.** Entrada verificada, SQL com marcadores, saída com `htmlspecialchars`. Uma não substitui a outra.

> **Erros: registre internamente, responda genericamente.** `error_log`, `PDOException`, nada de stack trace ao usuário.

> **Credenciais fora do código.** Ambiente, arquivo protegido, `.gitignore` e conta com privilégios mínimos.

> **Redirecione após `POST`.** `header('Location: ...'); exit;`.

---

*Recap produzido para a turma da Aula 20 — Módulo 5 · Desenvolvimento Web com PHP.*  
*Professor: Luis Felipe Araujo Lima*
