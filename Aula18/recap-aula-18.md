# 📘 Recap da Aula 18 — Dados da Requisição, PDO e SQL Injection (Módulos 5.3 e 5.4)

> **Tema da aula:** *Desenvolvimento Web com PHP — receber dados do usuário e consultar o banco com segurança*
> **Slides trabalhados:** *10 a 22* (PDO, superglobais `$_GET`/`$_POST`/`$_SERVER`, prepared statements e SQL Injection)
> **Módulo:** 5 · Desenvolvimento Web com PHP
> **Público-alvo:** iniciantes, quem faltou e quem quer revisar antes do próximo encontro.

**Objetivo:** fazer o PHP **receber dados do navegador** pelas superglobais (`$_GET`, `$_POST`,
`$_SERVER`), **validar antes de confiar** e falar com o MySQL usando **PDO** (conexão segura,
prepared statements, leitura de resultados e tratamento de erros). No caminho, entender por que
**concatenar SQL** abre a porta para **SQL Injection** — e como a parametrização fecha essa porta.

> [!TIP]
> A prática da aula está em **[`index.html`](index.html)** (o formulário) e em
> **[`index.php`](index.php)** (o script que recebe os dados).
> Rode na **raiz do repositório** com `php -S localhost:8000` e abra
> <http://localhost:8000/Aula18/index.html> — pelo terminal, `$_POST` chega vazio.

---

## 🗺️ Mapa da Aula

| Slide | Tópico | O que você aprende |
|:-----:|--------|--------------------|
| 10 | [PHP Data Objects](#-php-data-objects-pdo) | o que é o PDO e por que usá-lo |
| 11–14 | [Dados da requisição em PHP](#-dados-da-requisição-em-php) | `$_GET`, `$_POST` e `$_SERVER` com validação |
| 15 | [Conexão segura](#-conexão-segura) | DSN, credenciais fora do código e modo de erros |
| 16 | [Prepared statements](#-prepared-statements) | `prepare()` + `execute()` |
| 17 | [Tratamento de resultados](#-tratamento-de-resultados) | `fetch()`, `fetchAll()` e `FETCH_ASSOC` |
| 18 | [Erros, exceções e debugging](#-erros-exceções-e-debugging) | `PDOException`, log e resposta genérica |
| 19–22 | [SQL Injection](#-sql-injection-54) | o problema, os vetores de ataque e a prevenção |
| 💻 | [Prática: o primeiro formulário](#-prática-o-primeiro-formulário) | o ciclo requisição → resposta funcionando em PHP |

---

## 🧰 PHP Data Objects (PDO)

O **PDO** é a camada padrão do PHP para acessar bancos de dados relacionais: uma **API comum** para
vários bancos, com um **driver** específico para cada um (`pdo_mysql` é o driver do MySQL).

| Benefício | O que resolve |
|-----------|---------------|
| **Prepared statements** | consultas parametrizadas (proteção contra SQL Injection) |
| **Transações** | `beginTransaction()`, `commit()` e `rollBack()` |
| **Tratamento de exceções** | falhas viram `PDOException` e podem ser capturadas |
| **Modos de retorno** | cada linha pode voltar como array associativo, objeto etc. |

**Pré-requisitos:** PHP com a extensão `PDO` e o driver do banco. Para conferir:

```bash
php -m | grep -i pdo
# pdo_mysql
```

---

## 📥 Dados da requisição em PHP

O que o usuário digita ou clica chega ao PHP em **variáveis superglobais** — arrays disponíveis em
qualquer escopo:

| Superglobal | De onde vem | Uso típico |
|-------------|-------------|------------|
| `$_GET` | query string da URL (`?id=10`) | filtros, paginação, identificar um recurso |
| `$_POST` | corpo de formulários enviados com `POST` | cadastro, edição, envio de dados |
| `$_SERVER` | informações do servidor e da requisição atual | método HTTP, URI, alguns headers |

> [!IMPORTANT]
> **Regra fundamental:** `$_GET`, `$_POST` e parte de `$_SERVER` vêm do **cliente** — qualquer
> pessoa pode alterar esses valores. **Nunca confie diretamente neles**: valide **tipo**, **formato**
> e **autorização** antes de usar.

### `$_GET` — parâmetros da URL

```php
// /alunos.php?id=10
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit("ID inválido");
}
```

- A query string aparece na URL **independentemente do verbo HTTP**.
- `filter_input(..., FILTER_VALIDATE_INT)` devolve o inteiro — ou `false`/`null` quando o valor é
  inválido ou não foi enviado.
- **Cuidado:** não coloque senhas ou segredos na URL. Ela fica no histórico, nos logs do servidor e
  nos links compartilhados.

### `$_POST` — dados de formulário

```php
$nome = $_POST["nome"] ?? "";      // valor padrão se o campo não vier
if (!is_string($nome)) {           // barra valores com tipo inesperado
    http_response_code(400);
    exit;
}
$nome = trim($nome);               // remove espaços das pontas
if ($nome === "") {
    http_response_code(400);
    exit("Nome obrigatório");
}
```

- `?? ""` evita o aviso *Undefined array key* quando o campo não foi enviado.
- `is_string()` barra entradas com tipo inesperado: um campo enviado como `nome[]` chega como **array**.
- **JSON:** se o cliente enviar `application/json`, os dados **não** entram em `$_POST`. Nesse caso,
  leia `php://input` e valide o JSON separadamente.

### `$_SERVER` — método da requisição

```php
$metodo = $_SERVER["REQUEST_METHOD"] ?? "";

if ($metodo !== "POST") {
    header("Allow: POST");
    http_response_code(405);       // Method Not Allowed
    exit;
}
```

- `REQUEST_METHOD` informa o **verbo** usado na requisição (revisão da Aula 17).
- **Cuidado:** headers enviados pelo cliente **não são prova** de identidade ou de autorização.

---

## 🔐 Conexão segura

```php
$pdo = new PDO(
    "mysql:host=localhost;dbname=escola;charset=utf8mb4",   // DSN
    getenv("DB_USER"),                                       // usuário
    getenv("DB_PASS"),                                       // senha
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,         // falhas viram exceção
        PDO::ATTR_EMULATE_PREPARES => false,                 // prepared statements de verdade
    ]
);
```

| Item | Por quê |
|------|---------|
| **DSN** (`mysql:host=...;dbname=...;charset=utf8mb4`) | informa o driver, o servidor, o banco e o **charset** (`utf8mb4` guarda acentos e emojis) |
| **Credenciais por variáveis de ambiente** (`getenv`) | usuário e senha ficam **fora do código** versionado |
| **Conta com privilégios mínimos** | o usuário da aplicação só faz o que precisa nas tabelas do sistema |
| **`ERRMODE_EXCEPTION`** | um erro no banco lança `PDOException`, em vez de falhar em silêncio |
| **`EMULATE_PREPARES => false`** | o MySQL prepara a consulta de verdade, em vez de o PDO simular a preparação |

> [!NOTE]
> No XAMPP local, o usuário costuma ser `root`. Mesmo assim, mantenha as credenciais fora do código
> e nunca versione senhas. Em **produção**, proteja os segredos e, quando necessário, use **TLS** na
> conexão com o banco. No projeto da Aula 16 o banco se chamava `escola_sql`: ajuste o `dbname`.

---

## 🧷 Prepared statements

Um **prepared statement** separa a **estrutura** do SQL dos **valores**:

```php
// 1. PREPARAR: defina a estrutura SQL com marcadores
$stmt = $pdo->prepare('INSERT INTO alunos (nome) VALUES (:nome)');

// 2. EXECUTAR: envie os valores separadamente
$stmt->execute(['nome' => $nome]);
```

| Etapa | O que acontece |
|:-----:|----------------|
| **Preparar** | o banco recebe o SQL com marcadores (`:nome` ou `?`) e prepara a consulta |
| **Executar** | os valores viajam à parte e são tratados apenas como **dados** |
| **Limite** | parâmetros representam **valores** — nunca nomes de tabelas ou de colunas |

---

## 📤 Tratamento de resultados

| Recurso | Devolve |
|---------|---------|
| `fetch()` | **uma linha** ou `false` quando não há mais resultados |
| `fetchAll()` | **todas** as linhas restantes (use paginação para conjuntos grandes) |
| `PDO::FETCH_ASSOC` | cada linha como **array associativo** (`['id' => 1, 'nome' => 'Ana']`) |

```php
$stmt = $pdo->prepare('SELECT id, nome FROM alunos WHERE id = :id');
$stmt->execute(['id' => $id]);

$aluno = $stmt->fetch(PDO::FETCH_ASSOC);

if ($aluno === false) {           // nenhuma linha: o aluno não existe
    http_response_code(404);
    exit;
}

echo $aluno['nome'];              // ex.: Ana
```

Para **listar** várias linhas, use `fetchAll()` e percorra o array com `foreach` (laço revisitado
na Aula 07):

```php
$stmt = $pdo->prepare('SELECT id, nome FROM alunos ORDER BY nome');
$stmt->execute();

foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $aluno) {
    echo $aluno['id'] . ' - ' . $aluno['nome'] . PHP_EOL;
}
```

---

## 🐞 Erros, exceções e debugging

| Etapa | Prática |
|:-----:|---------|
| **Capturar** | `PDOException` permite tratar falhas de acesso ao banco |
| **Registrar** | use **logs protegidos**; evite registrar credenciais ou dados sensíveis |
| **Responder** | em produção, **não exponha** stack traces nem detalhes internos |

```php
try {
    $stmt->execute($params);
} catch (PDOException $e) {
    error_log('Falha no banco: ' . $e->getCode());   // vai para o log do servidor
    http_response_code(500);
    echo 'Erro interno';                             // mensagem genérica para o usuário
}
```

**Por que a mensagem é genérica?** Detalhes como nomes de tabelas, trechos de SQL ou caminhos do
servidor ajudam um atacante a conhecer a aplicação. O **log** guarda o que o desenvolvedor precisa;
o **usuário** recebe apenas o que pode ver.

---

## 💉 SQL Injection (5.4)

**SQL Injection** acontece quando **dados externos passam a alterar a estrutura de uma consulta
SQL**. As consequências vão de **exposição** a **modificação ou exclusão indevida** de dados.

### Como o ataque funciona

```php
// ANTIPADRÃO: não utilizar
$sql = "SELECT * FROM alunos WHERE nome = '" . $nome . "'";
```

A consulta depende de um texto montado por **concatenação**. Se alguém digitar `' OR '1'='1` no
campo, o SQL final vira:

```sql
SELECT * FROM alunos WHERE nome = '' OR '1'='1'
```

A condição `'1'='1'` é **sempre verdadeira** — e a consulta devolve **todos** os alunos. Em uma
tela de login, a mesma ideia (`' OR '1'='1` no campo de senha) faz o `WHERE` ser sempre verdadeiro
e libera o acesso sem a senha correta.

### Vulnerabilidades e vetores de ataque

| Vulnerabilidade | Descrição |
|-----------------|-----------|
| **Concatenação** | inserir diretamente valores do usuário em uma consulta é inseguro |
| **Privilégios excessivos** | uma conta de banco com permissões amplas aumenta o impacto de falhas |
| **Validação insuficiente** | validar dados é importante, mas **não substitui** a parametrização |

| Vetor | Exemplos |
|-------|----------|
| **Entradas HTTP** | campos de formulário, parâmetros de URL e corpos JSON |
| **Outras origens** | cookies, headers e dados armazenados anteriormente |

> [!WARNING]
> **Superfície de risco:** **qualquer** entrada usada na construção dinâmica de SQL precisa de
> tratamento adequado — não só os campos de formulário.

### Prevenção com PDO

```php
// Parametrizar: a instrução e os valores viajam separados
$stmt = $pdo->prepare('SELECT id, nome FROM alunos WHERE nome = :nome');
$stmt->execute(['nome' => $nome]);

$dados = $stmt->fetchAll(PDO::FETCH_ASSOC);
```

Com `prepare()` + `execute()`, o valor de `$nome` é sempre tratado como **dado** — mesmo que
contenha aspas, ele não muda o significado da consulta.

**E quando o que muda é a coluna, não o valor?** Parâmetros não servem para identificadores.
Nesse caso, escolha a partir de uma **lista permitida** (*whitelist*):

```php
$ordem = $_GET['ordem'] ?? 'nome';

$colunasPermitidas = ['id', 'nome'];
if (!in_array($ordem, $colunasPermitidas, true)) {
    $ordem = 'nome';
}

$stmt = $pdo->prepare("SELECT id, nome FROM alunos ORDER BY $ordem");
```

**Defesa em profundidade:** são várias camadas juntas — **validação** da entrada, **permissões
mínimas** no banco e **testes automatizados**. Se uma camada falhar, as outras seguram.

---

## 💻 Prática: o primeiro formulário

A aula terminou com um formulário HTML que envia dados para um script PHP — o ciclo
**requisição → resposta** da Aula 17 funcionando de verdade.

### O formulário (`index.html`)

```html
<form action="../Aula18/index.php" method="post">
    <input type="text"   name="nome">
    <input type="text"   name="email">
    <input type="number" name="idade">
    <button>Enviar</button>
</form>
```

Três atributos fazem tudo funcionar:

| Atributo | Papel |
|----------|-------|
| `action` | **para onde** os dados são enviados (o script PHP) |
| `method="post"` | **como** viajam (no corpo da requisição → `$_POST`) |
| `name` de cada campo | vira a **chave** dentro de `$_POST` (`$_POST['nome']`, `$_POST['email']`…) |

### O script (`index.php`)

```php
<?php
// Versão completa, no espírito do exemplo visto em aula
$nome  = $_POST['nome']  ?? '';
$email = $_POST['email'] ?? '';
$idade = $_POST['idade'] ?? 0;

if ($idade >= 18) {
    echo "Olá, {$nome}! Seu e-mail é {$email} e você é maior de idade.";
} else {
    echo "Olá, {$nome}! Você é menor de idade.";
}
```

O raciocínio anotado no topo do arquivo da aula:

```text
Request  → nome, e-mail e idade enviados pelo formulário
Response → se o usuário for maior de idade, os dados dele;
           se não for, uma mensagem de erro
```

### Desafio rápido: melhorar o exemplo

Abra o `index.php` da aula e aplique três melhorias:

1. **`??` em todos os campos.** O script também lê `$_POST['password']`, campo que o formulário não
   envia — sem o `??`, o PHP exibe o aviso *Undefined array key*.
2. **Mensagem do `else`.** No arquivo, os dois ramos dizem "maior de idade"; no `else`, o correto é
   "menor de idade".
3. **Idade validada.** Troque a leitura direta por
   `filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT)` para garantir que chegou um número.

As três ideias são as validações do slide 13: valor padrão com `??`, conferir o tipo e rejeitar o
que não é válido.

> [!NOTE]
> **Rodar pelo terminal não funciona** neste exemplo: `php index.php` não recebe `$_POST`.
> Use o servidor local, iniciado na **raiz do repositório**: `php -S localhost:8000`.

---

## 🧠 Teste seu conhecimento

1. De onde vêm os valores de `$_GET`, `$_POST` e `$_SERVER`? Por que não podemos confiar neles?
2. Por que não se deve colocar uma senha na URL?
3. O que faz `$_POST["nome"] ?? ""`? E por que verificar `is_string()`?
4. Como descobrir o verbo HTTP de uma requisição em PHP? O que responder se ele não for o esperado?
5. Por que as credenciais do banco devem ficar fora do código?
6. Quais são as duas etapas de um prepared statement?
7. O que um parâmetro **não** pode representar?
8. Qual a diferença entre `fetch()` e `fetchAll()`? O que `fetch()` devolve quando não há linha?
9. Por que a mensagem de erro para o usuário deve ser genérica?
10. O que é SQL Injection e como o PDO ajuda a prevenir?
11. Por que validar a entrada não substitui a parametrização?
12. No formulário da prática, qual atributo transforma cada campo em uma chave de `$_POST`?

<details>
<summary>🔎 Clique para ver as respostas</summary>

1. Vêm do **cliente** (URL, formulário, headers). Qualquer pessoa pode alterá-los: valide **tipo**, **formato** e **autorização**.
2. Porque a URL fica visível no histórico, nos logs do servidor e nos links compartilhados.
3. `?? ""` define um **valor padrão** quando o campo não foi enviado; `is_string()` barra tipos inesperados, como um **array** em `nome[]`.
4. Com `$_SERVER["REQUEST_METHOD"]`. Se não for o esperado, responda `405` com o header `Allow`.
5. Para não versionar senhas no repositório e para trocar as credenciais por ambiente sem mudar o código.
6. **Preparar** (`prepare()` com marcadores) e **executar** (`execute()` com os valores).
7. Nomes de **tabelas** ou de **colunas** — parâmetros representam apenas valores.
8. `fetch()` devolve **uma linha** (ou `false`); `fetchAll()` devolve **todas** as linhas restantes.
9. Para não revelar detalhes internos (tabelas, SQL, caminhos) que ajudariam um atacante. O que importa fica no **log**.
10. É quando dados externos alteram a **estrutura de uma consulta SQL** (por concatenação). O PDO previne com `prepare()` + `execute()`.
11. Porque a validação pode falhar ou ser contornada; a parametrização trata o valor sempre como **dado**. As duas se complementam.
12. O atributo **`name`** de cada `<input>`.

</details>

---

## 🗺️ Checklist de Estudos

- [ ] Ler parâmetros da URL com `$_GET` e validar com `filter_input()`
- [ ] Ler formulários com `$_POST`, usando `??` e `is_string()`
- [ ] Conferir o método com `$_SERVER["REQUEST_METHOD"]`
- [ ] Conectar ao MySQL com PDO (charset, exceções e credenciais fora do código)
- [ ] Usar `prepare()` + `execute()` em toda consulta
- [ ] Ler resultados com `fetch()`, `fetchAll()` e `PDO::FETCH_ASSOC`
- [ ] Tratar `PDOException` com log e resposta genérica
- [ ] Reconhecer SQL por concatenação como antipadrão e reescrever com parâmetros
- [ ] Escolher identificadores dinâmicos a partir de uma lista permitida
- [ ] Montar um formulário HTML com `action`, `method` e `name`

---

## 🔗 Links Úteis

- [Superglobais — php.net](https://www.php.net/manual/pt_BR/language.variables.superglobals.php)
- [`$_GET` — php.net](https://www.php.net/manual/pt_BR/reserved.variables.get.php)
- [`$_POST` — php.net](https://www.php.net/manual/pt_BR/reserved.variables.post.php)
- [`$_SERVER` — php.net](https://www.php.net/manual/pt_BR/reserved.variables.server.php)
- [`filter_input()` — php.net](https://www.php.net/manual/pt_BR/function.filter-input.php)
- [PDO — php.net](https://www.php.net/manual/pt_BR/book.pdo.php)
- [Conexões e gerenciamento de conexões (PDO) — php.net](https://www.php.net/manual/pt_BR/pdo.connections.php)
- [Prepared statements (PDO) — php.net](https://www.php.net/manual/pt_BR/pdo.prepared-statements.php)
- [`PDOStatement::fetch()` — php.net](https://www.php.net/manual/pt_BR/pdostatement.fetch.php)
- [`PDOStatement::fetchAll()` — php.net](https://www.php.net/manual/pt_BR/pdostatement.fetchall.php)
- [Erros e manipulação de erros (PDO) — php.net](https://www.php.net/manual/pt_BR/pdo.error-handling.php)
- [Injeção de SQL — Manual do PHP](https://www.php.net/manual/pt_BR/security.database.sql-injection.php)
- [OWASP — SQL Injection Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html)
- [W3Schools — PHP Form Handling](https://www.w3schools.com/php/php_forms.asp)
- [W3Schools — PHP Superglobals](https://www.w3schools.com/php/php_superglobals.asp)

---

## 💡 Dicas de ouro

> **Entrada é suspeita até ser validada.** Tipo, formato e autorização — nessa ordem.

> **`??` antes de ler `$_POST`.** Valor padrão evita aviso de chave inexistente.

> **Credenciais fora do código.** Variáveis de ambiente e conta com privilégios mínimos.

> **Prepare + execute.** Instrução de um lado, valores do outro — sempre.

> **`fetch()` para um, `fetchAll()` para todos.** E confira o `false` antes de usar a linha.

> **Parâmetro é valor, não nome.** Coluna dinâmica? Lista permitida.

> **Log detalhado, mensagem genérica.** O desenvolvedor investiga; o usuário só toma conhecimento.

---

*Recap produzido para a turma da Aula 18 — Módulo 5 · Desenvolvimento Web com PHP.*  
*Professor: Luis Felipe Araujo Lima*
