# 🏆 Desafio da Semana — Projeto `produtos` com PDO (CRUD + Busca + Edição + Exclusão)

> **Aula:** 20 — PDO: do zero ao CRUD
> **Módulo:** 5 · Desenvolvimento Web com PHP
> **Relacionado:** [`recap-aula-20.md`](recap-aula-20.md)
>
> Resolva **antes** de abrir o gabarito. Rode na pasta do projeto com `php -S localhost:8000`.
> Requer **PHP 8+ + pdo_mysql + MySQL**, com `DB_USER` e `DB_PASS` configurados no ambiente.

---

## 🎯 Objetivo

Transformar a tabela `produtos` em um **sistema web completo com PDO**: listar, cadastrar, buscar,
editar e excluir registros, com **consultas parametrizadas**, **validação no back-end**,
**tratamento de erros**, **escape de saída** e proteção para as ações de escrita. Parta do
exemplo dos slides (`conexao.php`, `index.php`, `novo.php`, `salvar.php`, `editar.php`,
`atualizar.php`, `excluir.php`) e complete o que falta.

---

## 🗄️ Setup

```sql
-- schema.sql
CREATE DATABASE IF NOT EXISTS loja_pdo
    CHARACTER SET utf8mb4;

USE loja_pdo;

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL
);
```

```bash
php -m                 # PDO e pdo_mysql aparecem?
php -S localhost:8000  # na pasta do projeto
```

```php
<?php
// conexao.php
$dsn = 'mysql:host=localhost;dbname=loja_pdo;charset=utf8mb4';

$pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASS'), [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);
```

---

## 📋 Requisitos funcionais

### 1️⃣ Listagem (`index.php`)
- Mostrar `id`, `nome`, `preco` de todos os produtos (`ORDER BY id`); mensagem quando não há nenhum.
- Link **Novo produto** e, por linha, ações **Editar** / **Excluir**.
- **Busca por nome** (`?q=`) usando `LIKE` **com parâmetros** (`'%' . $termo . '%'`), em `nome`.
- **Escape na saída** com `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`: conteúdo e atributos.
- Dinheiro em `R$` com `number_format(..., 2, ',', '.')` (lembre que o que é exibido não é SQL).

### 2️⃣ Create (`novo.php` + `salvar.php`)
- Formulário `method="post"`, `nome` (obrigatório, `maxlength="100"`), `preco`
  (`type="number"`, `min="0"`, `step="0.01"`, obrigatório).
- **Validação no back-end** (não só no HTML):
  - `$_SERVER['REQUEST_METHOD'] === 'POST'`;
  - `$nome`: string, não só espaços, `mb_strlen <= 100`, `trim`;
  - `$preco`: **não negativo**; numérico; no mínimo 2 casas decimais suportadas. Use o padrão da
    aula `/^\d{1,8}(\.\d{1,2})?$/D` **ou** `filter_var($preco, FILTER_VALIDATE_FLOAT,
    ['options' => ['min_range' => 0]])` + rejeição de tamanho — não aceite `abc`, `-1`, `1.234`;
  - rejeitar `nome[]`, `preco[]` (`is_string` antes de `trim`/`preg_match`).
- `INSERT` **parametrizado**; `(int)$pdo->lastInsertId()`.
- `header('Location: index.php'); exit;` (não reenviar no F5).
- Em caso de erro de validação: `http_response_code(400)` + mensagem amigável; em erro de banco:
  `PDOException` → log protegido + `http_response_code(500)` + mensagem genérica.
- **Rejeitar duplicidade?** (bônus) capture `PDOException` `23000`, verifique `errorInfo`, responda
  "e-mail já cadastrado" quando houver `UNIQUE`.

### 3️⃣ Read de um (`editar.php`)
- `id` por `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)`; `if (!$id || $id < 1)` → `400`.
- `SELECT ... WHERE id = :id`; `fetch()`; `if ($produto === false)` → **ID inexistente** (`404`).
- Formulário `method="post"`, `action="atualizar.php"`, campos `nome`/`preco` **preenchidos**,
  `id` em `hidden`, `value` **escapado**.
- Verificar **permissão** se houver login.

### 4️⃣ Update (`atualizar.php`)
- `id` por `filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)`; `!$id || $id < 1` → `400`.
- Revalidar `nome`, `preco` (mesmas regras do create); `id` positivo.
- **Antes:** confirmar se o `id` existe (`SELECT`, `fetch() === false` → `404`).
- `UPDATE produtos SET nome = :nome, preco = :preco WHERE id = :id` — **`WHERE` obrigatório**.
- `header('Location: index.php'); exit;`.
- Não bastar `rowCount() === 0`: pode ser "não existe" ou "nada mudou". Use o `SELECT` antes.

### 5️⃣ Delete (`excluir.php`)
- **Só `POST`.** `GET` → `405` + `header('Allow: POST')`; nunca um link `GET` que remove.
- `id` por `filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)`; `!$id || $id < 1` → `400`.
- `DELETE FROM produtos WHERE id = :id` — **`WHERE` obrigatório**; nunca `DELETE FROM produtos;`.
- `$stmt->rowCount() === 1` → removido; `=== 0` → id inexistente.
- `header('Location: index.php'); exit;`.
- **Proteção** (como nos slides): `POST` + **autorização** + **CSRF** + confirmação se for
  irreversível. **CSRF:** `$_SESSION['csrf'] ??= bin2hex(random_bytes(32))`; campo `hidden`
  `name="csrf"` em **todos** os formulários de escrita; no back-end,
  `hash_equals($_SESSION['csrf'] ?? '!', $token)` com `$token = $_POST['csrf'] ?? ''`, respondendo
  `403`. (Se a autenticação da Aula 19 estiver em uso, verificar `session_start()` + login.)

### 6️⃣ Erros e segurança
- `PDO::ERRMODE_EXCEPTION`; `catch (PDOException $e)`.
- `error_log(...)`; **nada** de `$e->getMessage()`, stack trace, SQL, senhas ou `phpinfo` para o
  usuário final; `display_errors` off em produção.
- Credenciais por **variáveis de ambiente** ou arquivo protegido; **fora do repositório**
  (`.gitignore`, `git check-ignore`). Conta com **privilégios mínimos**
  (`SELECT`, `INSERT`, `UPDATE`, `DELETE` nas tabelas necessárias — não `root` em produção).
- Nunca concatene valores em SQL. Validação + parametrização + escape de saída **juntas**.
- `ORDER BY` dinâmico? coluna + direção por **lista permitida** (`in_array(..., true)`); tabela /
  coluna nunca por parâmetro.

---

## 🧠 Conceitos obrigatórios

| Conceito | Onde aparece no desafio |
|----------|-------------------------|
| Conexão PDO | `conexao.php`; DSN `mysql:host=...;dbname=...;charset=utf8mb4`; `getenv` |
| `PDO::ATTR_ERRMODE` | `PDO::ERRMODE_EXCEPTION` |
| `PDO::ATTR_DEFAULT_FETCH_MODE` | `PDO::FETCH_ASSOC` |
| `PDO::ATTR_EMULATE_PREPARES` | `false` |
| `query()` × `exec()` × `prepare() + execute()` | `query` só SQL fixo; `exec` sem linhas; `prepare` + `execute` para valores |
| Prepared statements | todos os `INSERT`/`SELECT`/`UPDATE`/`DELETE`; marcadores `?` ou `:nome` |
| `fetch()` × `fetchAll()` | uma linha + `false`; todas; `=== false` |
| `FETCH_ASSOC` × `FETCH_OBJ` | `$p['nome']`; `$p->nome` |
| `INSERT` | colunas explícitas; `nome`, `preco`; `lastInsertId()` |
| `SELECT` | todos + por `id` + `LIKE`; `ORDER BY`; `WHERE` |
| `UPDATE` | `SET` + `WHERE id = :id`; `rowCount()` |
| `DELETE` | `WHERE id = :id`; `rowCount()`; `POST` + autorização + CSRF |
| Validação | `trim`, `is_string`, `filter_input`, `preg_match`, `mb_strlen`, tipo, faixa, existência, `FILTER_VALIDATE_INT` |
| `PDOException` | `try/catch`, `error_log`, resposta genérica, `http_response_code` |
| Saída segura | `htmlspecialchars` |
| `POST` + *PRG* | `header('Location: index.php'); exit;` após gravar |

---

## 🏁 Como testar

**Fluxo principal (o que os slides pedem):**
1. **Cadastre três produtos pelo formulário.** Confira no `SELECT` e na listagem.
2. **Crie a tela de edição** + **botão de exclusão via `POST`.** Abra `editar.php?id=1`, altere,
   salve; exclua pelo formulário da linha; recarregue.
3. **Busca por nome com `LIKE` e parâmetros:** `Mouse`, `mou`, `monitor`, `%` (o que acontece?
   curingas), `' OR '1'='1`.
4. **Testes de inválidos:** **nome vazio**, **preço negativo**, preço `abc`, preço `1.234`, nome
   com `<script>`, **ID inexistente** (`id=99999`, `id=abc`, `id=-1`, `id=0`, `id=1 OR 1=1`).

**Testes extras:** `nome[]`, `preco[]`, `POST` vs `GET`, `GET` em `excluir.php`, token CSRF
ausente/incorreto, acesso sem permissão, erro de conexão, `UPDATE`/`DELETE` sem `WHERE` (em banco
de teste!), `SELECT` que retorna `false`, `rowCount() === 0`, `lastInsertId()`, `rollBack` quando
houver transação.

**Cenário de SQL Injection:** em todo campo, teste `' OR '1'='1`, `'); DROP TABLE produtos; --`,
`' UNION SELECT ...`, `1; DELETE FROM produtos`. Com `prepare()` + `execute()`, o valor é tratado
como **dado**, não como SQL.

---

## ✅ Critérios de avaliação

- [ ] `conexao.php` com **PDO**, `mysql:host...;dbname...;charset=utf8mb4`, `getenv`, `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES=false`
- [ ] Nenhuma credencial no código versionado
- [ ] `index.php` lista produtos com `fetchAll()`, `ORDER BY`, `htmlspecialchars`, e mostra **Novo / Editar / Excluir**
- [ ] Busca por nome com `LIKE` **parametrizado**; termos vazios; resultado vazio
- [ ] `novo.php` + `salvar.php`: formulário `POST`, `nome`, `preco`, validação back-end, `INSERT` `prepare/execute`, `lastInsertId`, `header(Location); exit`
- [ ] `editar.php`: `id` `filter_input`, `1`, `SELECT`, `fetch()`, `=== false`, formulário preenchido e `hidden id`, escape
- [ ] `atualizar.php`: `id`, `nome`, `preco` revalidados; `UPDATE ... WHERE id = :id`; `POST`; existência; `rowCount` interpretado
- [ ] `excluir.php`: **só `POST`**; `id`; `DELETE ... WHERE id = :id`; `rowCount`; `POST` + **autorização** + **CSRF** + confirmação
- [ ] **Sem SQL por concatenação**; sem `addslashes`; identificadores dinâmicos por lista permitida
- [ ] **Nome vazio**, **preço negativo**, preço inválido, **ID inexistente**, entradas com `[]`, `' OR '1'='1` são tratados
- [ ] `PDOException` capturado; `error_log`; mensagem genérica; nenhum detalhe interno
- [ ] `UPDATE` / `DELETE` **sempre** com `WHERE`; testado antes por `SELECT`
- [ ] **Sem `WHERE`, todas as linhas podem mudar / a tabela é esvaziada** (avisado!)
- [ ] `POST` + *PRG*; `Location` + `exit`

---

## ⭐ Bônus

1. **Transações.** `beginTransaction()`, `commit()`, `rollBack()`, `inTransaction()`; operação que
   altera várias tabelas e precisa ser atômica.
2. **`rowCount()` afinado.** `SELECT` para existência; no MySQL `UPDATE` conta linhas alteradas;
   `DELETE` conta removidas; `0` não é necessariamente erro SQL.
3. **`LIMIT` + `OFFSET`** com `PDO::PARAM_INT`, paginação; `ORDER BY` + `ORDER` por lista permitida.
4. **Unicidade** (`UNIQUE` no `nome`, por exemplo) + mensagem amigável tratando `PDOException`.
5. **`LIKE` escape:** `LIKE ? ESCAPE '!'`, tratando `%` / `_` do usuário; case-sensitivity e
   acentos conforme `COLLATION`.
6. **Controle de acesso + CSRF** completo, reusando a sessão da Aula 19; `session_regenerate_id`.
7. **`FETCH_OBJ`** / `FETCH_CLASS`; `FETCH_COLUMN`; `fetchColumn('COUNT...')`.
8. **Migrar uma das atividades** (`hotel`, `padaria`, `login`, `produtos`) do `usuarios.php`
   (array em arquivo) / arrays para MySQL + PDO, com `password_hash` / `password_verify`.
9. **Camadas** da Aula 17: `conexao.php` → Repository; regras em Service; `index.php`/`*.php` como
   Controller. `htmlspecialchars` na saída; `json_encode` + `Content-Type` se montar uma API.

---

## 🧩 Dicas

- **Faça um `SELECT` com o mesmo `WHERE` antes** de `UPDATE` ou `DELETE`.
- **Confira `id`** em `editar`, `atualizar`, `excluir`.
- **`is_string` antes de `trim` / `preg_match`.**
- **`??` evita chave inexistente; `??` não evita `TypeError`.**
- **`htmlspecialchars` na saída; `prepare` na entrada. São camadas diferentes.**
- **`PDOException` não é `Exception` comum**, mas estende `Exception`; `catch (PDOException $e)`.
- **Log detalhado, resposta genérica.**

---

## 🔗 Links Úteis

- [Recap da Aula 20](recap-aula-20.md)
- [Manual Principal do PDO](https://www.php.net/manual/pt_BR/book.pdo.php)
- [A Classe `PDO`](https://www.php.net/manual/pt_BR/class.pdo.php)
- [Gerenciamento de Conexões](https://www.php.net/manual/pt_BR/pdo.connections.php)
- [Prepared statements](https://www.php.net/manual/pt_BR/pdo.prepared-statements.php)
- [`PDOStatement::fetch()`](https://www.php.net/manual/pt_BR/pdostatement.fetch.php) · [`fetchAll()`](https://www.php.net/manual/pt_BR/pdostatement.fetchall.php) · [`execute()`](https://www.php.net/manual/pt_BR/pdostatement.execute.php)
- [`PDO::query()`](https://www.php.net/manual/pt_BR/pdo.query.php) · [`PDO::exec()`](https://www.php.net/manual/pt_BR/pdo.exec.php) · [`PDO::lastInsertId()`](https://www.php.net/manual/pt_BR/pdo.lastinsertid.php)
- [Erros e tratamento de erros](https://www.php.net/manual/pt_BR/pdo.error-handling.php) · [`PDOException`](https://www.php.net/manual/pt_BR/class.pdoexception.php)
- [Injeção de SQL](https://www.php.net/manual/pt_BR/security.database.sql-injection.php) · [`htmlspecialchars()`](https://www.php.net/manual/pt_BR/function.htmlspecialchars.php) · [`filter_input()`](https://www.php.net/manual/pt_BR/function.filter-input.php)
- [Treating PHP Delusions — PDO Tutorial](https://phpdelusions.net/pdo) *(em inglês)*
- [PDO & Prepared Statements Snippets](https://gist.github.com/bradtraversy/147443539b7e1afafa17e6392f072720) *(em inglês)*
- [PDO · Introdução a linguagem PHP](https://alefesouza.github.io/php-tutorial/database/pdo.html) *(em português)*
- [OWASP — SQL Injection Prevention](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html) · [Query Parameterization](https://cheatsheetseries.owasp.org/cheatsheets/Query_Parameterization_Cheat_Sheet.html) · [XSS Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html) · [CSRF Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)
- [CRUD com PHP PDO e MySQL 2026](https://www.youtube.com/watch?v=i6xnGe_pcOQ) · [Playlist: PHP Data Objects (PDO)](https://www.youtube.com/playlist?list=PLfdtiltiRHWHkDwEoZ29Q9FKtWVjA46HC)

---

<details>
<summary>🔓 Gabarito de referência (tente sozinho primeiro!)</summary>

**Validação compartilhada** (ex.: `validar.php` incluído pelos handlers; ou função em `conexao.php`):

```php
<?php
function dadosProdutoValidos(string $nome, string $preco): bool
{
    return $nome !== ''
        && mb_strlen($nome) <= 100
        && preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $preco) === 1;
}

function lerTexto(string $chave, array $origem): string
{
    $valor = $origem[$chave] ?? '';

    return is_string($valor) ? trim($valor) : '';
}
```

**`salvar.php`:**

```php
<?php
require 'conexao.php';
require 'validar.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$nome  = lerTexto('nome', $_POST);
$preco = lerTexto('preco', $_POST);

if (!dadosProdutoValidos($nome, $preco)) {
    http_response_code(400);
    echo 'Dados inválidos.';
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO produtos (nome, preco)
     VALUES (?, ?)'
);
$stmt->execute([$nome, $preco]);

$id = (int) $pdo->lastInsertId();

header('Location: index.php');
exit;
```

**`atualizar.php`:**

```php
<?php
require 'conexao.php';
require 'validar.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$id    = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome  = lerTexto('nome', $_POST);
$preco = lerTexto('preco', $_POST);

if (!$id || $id < 1 || !dadosProdutoValidos($nome, $preco)) {
    http_response_code(400);
    echo 'Dados inválidos.';
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM produtos WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
if ($stmt->fetch() === false) {                     // id inexistente
    http_response_code(404);
    echo 'Produto não encontrado.';
    exit;
}

$stmt = $pdo->prepare(
    'UPDATE produtos SET nome = :nome, preco = :preco
     WHERE id = :id'
);
$stmt->execute(['nome' => $nome, 'preco' => $preco, 'id' => $id]);

header('Location: index.php');
exit;
```

**`excluir.php`:**

```php
<?php
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {        // nunca GET
    header('Allow: POST');
    http_response_code(405);
    exit;
}

// Sessão + autorização + CSRF (aula 19):
session_start();
if (empty($_SESSION['usuario_id'])) {               // autenticação
    http_response_code(401);
    exit;
}
if (!in_array('produtos.delete', $_SESSION['permissoes'] ?? [], true)) {   // autorização
    http_response_code(403);
    exit;
}
$token = $_POST['csrf'] ?? '';
if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '!', $token)) {
    http_response_code(403);
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit;
}

$stmt = $pdo->prepare('DELETE FROM produtos WHERE id = :id');
$stmt->execute(['id' => $id]);

$removido = $stmt->rowCount() === 1;                // 0 = id inexistente

header('Location: index.php');
exit;
```

**Busca `LIKE`:**

```php
$termo = trim(is_string($_GET['q'] ?? '') ? $_GET['q'] : '');

if ($termo === '') {
    $produtos = $pdo->query('SELECT * FROM produtos ORDER BY id')->fetchAll();
} else {
    $stmt = $pdo->prepare(
        'SELECT * FROM produtos
         WHERE nome LIKE ?
         ORDER BY id'
    );
    $stmt->execute(['%' . $termo . '%']);
    $produtos = $stmt->fetchAll();
}
```

**Escape de saída:**

```php
function e(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
```

```php
<td><?= e($p['nome']) ?></td>
<td>R$ <?= e(number_format((float) $p['preco'], 2, ',', '.')) ?></td>
<a href="editar.php?id=<?= (int) $p['id'] ?>">Editar</a>
```

**Tratamento de erros:**

```php
try {
    // conexão + operações...
} catch (PDOException $e) {
    error_log('PDO: ' . $e->getMessage());
    http_response_code(500);
    echo 'Erro interno. Tente novamente mais tarde.';
}
```

</details>

---

*Desafio da Semana da Aula 20 — Módulo 5 · Desenvolvimento Web com PHP.*  
*Professor: Luis Felipe Araujo Lima*
