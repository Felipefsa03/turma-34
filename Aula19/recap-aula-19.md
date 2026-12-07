# 📘 Recap da Aula 19 — Cookies, Sessões e Segurança (Módulos 5.5 a 5.7)

> **Tema da aula:** *Desenvolvimento Web com PHP — manter o usuário conectado e proteger a aplicação*
> **Slides trabalhados:** *23 a 38* (cookies, sessões, segurança básica, projeto prático e checklist de entrega)
> **Módulo:** 5 · Desenvolvimento Web com PHP
> **Público-alvo:** iniciantes, quem faltou e quem quer revisar antes do próximo encontro.

**Objetivo:** resolver o problema que o HTTP cria — **cada requisição é independente**, então o
servidor não lembra de quem acabou de fazer login. Com **cookies** e **sessões** o contexto passa a
existir entre requisições; com **hash de senhas**, **HTTPS** e **tokens CSRF** a aplicação fica
protegida. Na prática, o mini sistema de **cadastro e login** da pasta `login/`.

> [!TIP]
> A prática da aula é o mini sistema de cadastro e login em **[`login/`](login/)**:
> [`cadastro.html`](login/cadastro.html) + [`cadastro.php`](login/cadastro.php) e
> [`login.html`](login/login.html) + [`login.php`](login/login.php).
> Rode na **raiz do repositório** com `php -S localhost:8000` e abra
> <http://localhost:8000/Aula19/login/index.html>.

---

## 🗺️ Mapa da Aula

| Slide | Tópico | O que você aprende |
|:-----:|--------|--------------------|
| 23–27 | [Cookies](#-cookies) | o que são, criação, leitura, expiração e casos de uso |
| 28 | [Sessões em PHP](#-sessões-em-php) | estado no servidor e cookie de sessão |
| 29 | [Gerenciamento de estado](#-gerenciamento-de-estado) | configurar, renovar e encerrar a sessão |
| 30 | [Autenticação](#-autenticação) | `password_verify()` + sessão |
| 31 | [Controle de acesso](#-controle-de-acesso) | autenticação × autorização |
| 32–33 | [Segurança básica e hashing de senhas](#-segurança-básica-e-hashing-de-senhas) | `password_hash()` e `password_verify()` |
| 34–35 | [HTTPS e CSRF](#-https-e-csrf) | TLS e token por sessão |
| 36–37 | [Projeto e checklist de entrega](#-projeto-e-checklist-de-entrega) | sistema de alunos com PDO, login e CSRF |
| 💻 | [Prática: cadastro e login](#-prática-cadastro-e-login) | o mini sistema da pasta `login/` |

---

## 🍪 Cookies

Como o HTTP é **sem estado** (Aula 17), o servidor precisa de uma forma de reconhecer o navegador
nas próximas requisições. Um **cookie** é um **pequeno dado armazenado pelo navegador** e reenviado
ao servidor em requisições compatíveis.

- Todo cookie tem **domínio**, **caminho**, **prazo** e **atributos de segurança**.
- **Limite:** não armazene senhas nem informações sensíveis em texto puro.

### Criação — `setcookie()`

```php
setcookie('tema', 'escuro', [
    'expires' => time() + 86400,   // 1 dia a partir de agora
    'path' => '/',                 // vale para o site inteiro
    'secure' => true,              // só é enviado em HTTPS
    'httponly' => true,            // o JavaScript da página não lê o cookie
    'samesite' => 'Lax'            // controla o envio em requisições de outros sites
]);
```

`setcookie()` envia o header **`Set-Cookie`** na resposta — por isso, assim como `header()`, precisa
ser chamado **antes de qualquer saída**. O valor só aparece em `$_COOKIE` **na próxima requisição**,
quando o navegador devolve o cookie.

### Leitura — `$_COOKIE`

```php
$tema = $_COOKIE['tema'] ?? 'claro';                // valor padrão

if (!in_array($tema, ['claro', 'escuro'], true)) {  // validação
    $tema = 'claro';
}
```

- Use `??` para lidar com a **ausência** do cookie.
- Cookies são **controlados pelo cliente**: nunca confie neles como autorização.

### Expiração e remoção

| Tipo | Quando termina |
|------|----------------|
| **Persistente** | tem prazo futuro; sobrevive ao fechamento do navegador |
| **De sessão** | sem prazo explícito; normalmente dura enquanto o navegador estiver aberto |

Não existe "função de apagar cookie". Para **remover**, envie novamente o **mesmo nome, domínio e
caminho** com o prazo **no passado**:

```php
setcookie('tema', '', [
    'expires' => time() - 3600,   // uma hora atrás
    'path' => '/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);
```

### Casos de uso

| Caso | Exemplo |
|------|---------|
| **Preferências** | tema, idioma e configurações de interface |
| **Identificação de sessão** | o cookie transporta um **identificador opaco** da sessão (em vez do conteúdo) |
| **Privacidade** | colete somente o necessário e considere consentimento quando aplicável |

---

## 🔑 Sessões em PHP

Guardar dados no próprio cookie é arriscado, porque o cliente pode ler e alterar o valor. A
**sessão** inverte a lógica: os dados ficam **no servidor** e o navegador carrega apenas um
**identificador** (por padrão, no cookie `PHPSESSID`).

```php
// Requisição 1: gravar
session_start();
$_SESSION['usuario_id'] = 42;

// Requisição 2 (outra página): ler
session_start();
$id = $_SESSION['usuario_id'] ?? null;
```

| Conceito | O que é |
|----------|---------|
| **Estado no servidor** | os dados da sessão ficam no servidor, associados a um identificador |
| **Cookie de sessão** | transporta o **identificador**, não todo o conteúdo |
| **Inicialização** | `session_start()` deve ocorrer **antes de enviar a resposta** (antes de qualquer `echo`) |

### Cookie ou sessão?

| | Cookie comum | Sessão |
|---|---|---|
| Onde o dado vive | no navegador | no servidor |
| O que viaja em cada requisição | o próprio valor | só um identificador |
| Quem controla | o cliente (pode ler e alterar) | o servidor |
| Uso típico | preferências (tema, idioma) | login, carrinho, mensagens |

**Checkpoint:** onde guardar "usuario_logado = sim"? **Na sessão.** Num cookie comum, qualquer
pessoa poderia alterar o valor e entrar sem senha.

---

## 🧭 Gerenciamento de estado

| Ação | Prática |
|:----:|---------|
| **Configurar** | defina atributos seguros do cookie e habilite o *strict mode* |
| **Renovar** | regenere o identificador após autenticar ou mudar um privilégio |
| **Encerrar** | no logout, limpe os dados, invalide a sessão e expire o cookie |

```php
// Configurar: antes de session_start()
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax',
    'path' => '/'
]);
session_start();
```

- **`secure`** e **`httponly`** protegem o cookie de sessão: só via HTTPS e sem acesso pelo JavaScript.
- **Strict mode** faz o servidor recusar identificadores de sessão que ele mesmo não criou.
- **`session_regenerate_id(true)`** cria um identificador novo e descarta o antigo.

> [!NOTE]
> Os exemplos dos slides **pressupõem HTTPS**. No servidor local (`http://localhost:8000`), teste
> sem `'secure' => true` para não depender do comportamento do navegador com cookies seguros em HTTP.

**Logout** em três passos — limpar, invalidar e expirar o cookie:

```php
session_start();
$_SESSION = [];          // 1. limpa os dados da sessão atual

// 2. expira o cookie de sessão no navegador
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

session_destroy();       // 3. invalida a sessão no servidor

header('Location: login.html');
exit;
```

---

## 🎫 Autenticação

Autenticar é conferir **quem é o usuário**, em três passos:

| Passo | Prática |
|:-----:|---------|
| **Identificar** | busque o usuário por um identificador **validado** (por exemplo, o e-mail) |
| **Verificar** | compare a senha com o **hash** usando `password_verify()` |
| **Estabelecer sessão** | após o sucesso, regenere o ID e registre a identidade autenticada |

```php
// $usuario: resultado da busca no banco (false se não encontrou)
if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
    session_regenerate_id(true);                   // novo ID após o login
    $_SESSION['usuario_id'] = $usuario['id'];      // o servidor "lembra" quem logou
} else {
    http_response_code(401);
    exit('Credenciais inválidas');                 // mensagem única, sem pistas
}
```

- **Mensagem única:** "Credenciais inválidas" não revela se o e-mail existe, evitando que um
  atacante descubra quais contas estão cadastradas.
- O trecho pressupõe `session_start()` no início do script e entrada já validada.

---

## 🚧 Controle de acesso

| Conceito | Responde |
|----------|----------|
| **Autenticação** | **quem** é o usuário? |
| **Autorização** | ele **pode** executar esta ação ou acessar este recurso? |

```php
session_start();

// Autenticação: há alguém logado?
if (empty($_SESSION['usuario_id'])) {
    http_response_code(401);
    exit;
}

// Autorização: $permissoes consultadas no servidor
if (!in_array('alunos.editar', $permissoes, true)) {
    http_response_code(403);
    exit;
}
```

> [!IMPORTANT]
> **Não basta esconder botões no front-end.** Qualquer pessoa pode montar a requisição sem passar
> pela interface. **Verifique cada ação protegida no back-end.**

---

## 🔒 Segurança básica e hashing de senhas

A segurança da aplicação se apoia em três frentes:

| Frente | Práticas |
|--------|----------|
| **Proteger credenciais** | hash de senhas e transporte criptografado (HTTPS) |
| **Proteger operações** | validação, autorização, tokens CSRF e consultas parametrizadas |
| **Proteger a saída** | escape de HTML conforme o contexto, para reduzir riscos de **XSS** |

### Hashing de senhas

Um **hash** não é criptografia reversível: a senha **não deve ser recuperável** a partir do valor
armazenado. O PHP já traz as funções necessárias:

```php
// No cadastro: gera o hash (com salt e algoritmo adequado)
$hash = password_hash($senha, PASSWORD_DEFAULT);
// Armazene $hash no banco (VARCHAR(255)).

// No login: compara a senha digitada com o hash salvo
$valida = password_verify($senha, $hash);

// Use password_needs_rehash() quando o algoritmo ou o custo mudar
if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
    $hash = password_hash($senha, PASSWORD_DEFAULT);   // atualize o hash armazenado
}
```

> [!WARNING]
> **Nunca compare dois hashes com `===`.** Cada chamada de `password_hash()` gera um hash
> **diferente** para a mesma senha, por causa do *salt* aleatório. A única forma correta de
> conferir é `password_verify()`.

---

## 🧯 HTTPS e CSRF

### HTTPS

- **HTTP sobre TLS:** protege a **confidencialidade** e a **integridade** dos dados em trânsito —
  senhas e sessões não podem ser lidas nem alteradas no caminho.
- **Certificados:** permitem ao navegador validar a **identidade do servidor**.
- **Boas práticas:** redirecione HTTP para HTTPS, use cookies com `Secure` e configure **HSTS**
  quando adequado.

### CSRF — *Cross-Site Request Forgery*

**O risco:** enquanto o usuário está logado, um **site externo** pode induzir o navegador dele a
enviar uma requisição para a sua aplicação — por exemplo, uma exclusão que ele não pediu. Como a
sessão está ativa, o servidor aceitaria.

**A defesa:** um **token imprevisível** gerado na sessão e enviado no formulário.

```php
// Ao renderizar o formulário: cria o token (uma vez por sessão)
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
// Envie o token em um campo oculto.
```

```html
<!-- campo oculto dentro do formulário -->
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
```

```php
// Ao receber o POST: compare antes de executar a alteração
$token = $_POST['csrf'] ?? '';

if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '!', $token)) {
    http_response_code(403);
    exit;
}
```

- `random_bytes(32)` garante que o token não é adivinhável; `hash_equals()` compara os dois valores
  sem vazar informações pelo tempo de execução.
- O atributo **`SameSite`** dos cookies é uma **defesa complementar**, não um substituto do token.

---

## 🏁 Projeto e checklist de entrega

O **projeto prático do módulo** é um **sistema de alunos**, dividido em três partes:

| Parte | O que fazer |
|:-----:|-------------|
| **1. Persistência** | crie a tabela `alunos` (`id`, `nome`, `email`) e implemente cadastro e listagem usando **PDO** |
| **2. Autenticação** | implemente **login** e **logout** com sessões e **hashing** de senhas |
| **3. Proteção** | valide dados, proteja as ações de escrita com **CSRF** e verifique **permissões** |

| Área | O que será conferido |
|------|----------------------|
| **HTTP e arquitetura** | métodos e códigos coerentes; responsabilidades separadas |
| **Banco de dados** | consultas parametrizadas, tratamento de erros e credenciais fora do código |
| **Segurança** | testes com entradas inválidas, acesso sem sessão, token CSRF incorreto e escape de saída |

---

## 💻 Prática: cadastro e login

A pasta [`login/`](login/) tem um mini sistema que usa o que foi visto na aula. Ele ainda **não usa
banco de dados**: o arquivo `dtb.php` faz o papel de "banco" com um array.

| Arquivo | Papel |
|---------|-------|
| [`index.html`](login/index.html) | página inicial: links *Cadastre-se* e *Faça login* |
| [`cadastro.html`](login/cadastro.html) | formulário de cadastro (nome, e-mail, senha) |
| [`cadastro.php`](login/cadastro.php) | valida o nome e adiciona o usuário ao array com a senha em **hash** |
| [`login.html`](login/login.html) | formulário de login (nome e senha) |
| [`login.php`](login/login.php) | confere a senha com `password_verify()` e abre a **sessão** |
| [`dtb.php`](login/dtb.php) | "banco" provisório: array `$users` com um usuário de exemplo |
| [`index.php`](login/index.php) | variação do cadastro que redireciona para `login.php` |

### O "banco" provisório (`dtb.php`)

```php
$users = [
    [
        "username" => "wagner",
        "email"    => "wagner@coude.io",
        "password" => password_hash("123456", PASSWORD_DEFAULT)   // nunca a senha em texto
    ]
];
```

### Cadastro (`cadastro.php`)

```php
include 'dtb.php';                      // disponibiliza $users

if ($_POST) {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    if (empty($nome)) {
        echo "O campo nome é obrigatório.";
    } else {
        $users[] = [
            "username" => $nome,
            "email"    => $email,
            "password" => password_hash($senha, PASSWORD_DEFAULT)   // grava o hash
        ];
        header('Location: login.html');  // redireciona para o login
        exit;
    }
}
```

### Login (`login.php`)

```php
include 'dtb.php';

if ($_POST) {
    $nome  = $_POST['nome'] ?? '';
    $senha = $_POST['senha'] ?? '';

    foreach ($users as $user) {
        if ($user['username'] === $nome && password_verify($senha, $user['password'])) {
            session_start();                     // só depois de conferir a credencial
            $_SESSION['email'] = $user['email']; // o servidor "lembra" quem logou

            header('Location: area.php');        // vai para a página restrita
            exit;
        }
    }

    echo "Email ou senha incorretos.";           // mensagem única
}
```

### Página restrita (`area.php`)

Depois do login, cada página protegida começa conferindo a sessão (slide 31):

```php
<?php
// area.php — página restrita: bloqueia quem não está logado
session_start();

if (empty($_SESSION['email'])) {
    header('Location: login.html');
    exit;
}

echo 'Bem-vindo, ' . htmlspecialchars($_SESSION['email']);
```

### Cinco ajustes para o exemplo funcionar de ponta a ponta

Os trechos acima seguem a lógica da aula, mas o sistema da pasta `login/` é um **primeiro passo**.
Revise estes pontos:

1. **Nome dos campos no login.** `login.html` envia o campo `nome`, mas o `login.php` da pasta lê
   `$_POST['email']` — com nomes diferentes, o login nunca confere.
2. **`exit;` após o redirecionamento.** No `login.php` da pasta, ele não existe: o script continua
   rodando depois de definir o `Location` e ainda executa o `echo` de erro e o `var_dump` do final.
3. **Destino do login.** O redirecionamento aponta para `dtb.php`, que apenas define o array. Crie
   uma página restrita (como a `area.php` acima) e aponte para ela.
4. **O cadastro não persiste.** `$users[] = [...]` altera o array **só na memória**: na requisição
   seguinte, `dtb.php` é incluído de novo com apenas o usuário de exemplo. Para o cadastro "gravar",
   é preciso salvar no **banco de dados com PDO** — exatamente o que o projeto do módulo pede.
5. **`var_dump($users)`.** Ele existe para **depurar** (revisão de debugging da Aula 08) e mostra os
   hashes de todos os usuários. Remova antes de publicar.

> [!TIP]
> Uma atividade derivada desta prática: [`hotel/`](hotel/) (cadastro + login + reservas).
> Repete o fluxo com os ajustes acima já aplicados, tem uma página restrita (`area.php`) com dados
> guardados na sessão e salva os usuários em `usuarios.php`. Outra atividade, na Aula 20, está em
> [`../Aula20/padaria/`](../Aula20/padaria/).

---

## 🧠 Teste seu conhecimento

1. Por que HTTP ser "sem estado" é um problema para um login?
2. Onde os dados de um cookie ficam armazenados? E os de uma sessão?
3. O que fazem os atributos `Secure` e `HttpOnly` de um cookie?
4. Como remover um cookie?
5. Por que não se deve guardar "usuario_logado = sim" em um cookie comum?
6. O que o navegador guarda para manter uma sessão ativa?
7. Por que regenerar o identificador da sessão após o login?
8. Qual a diferença entre autenticação e autorização? Quais status codes correspondem a cada falha?
9. Por que `password_hash()` gera hashes diferentes para a mesma senha? Como comparar, então?
10. O que é CSRF e como o token ajuda a prevenir?
11. Por que esconder um botão no front-end não protege uma ação?
12. No exemplo da aula, por que o cadastro "some" quando a página é recarregada?

<details>
<summary>🔎 Clique para ver as respostas</summary>

1. Porque cada requisição é **independente**: sem cookies ou sessões, o servidor não saberia quem acabou de fazer login.
2. O cookie fica **no navegador**; os dados da sessão ficam **no servidor** (o navegador guarda só o identificador).
3. `Secure` restringe o envio do cookie ao **HTTPS**; `HttpOnly` impede o acesso direto ao cookie pelo **JavaScript** da página.
4. Não há função de apagar: reenvie o cookie com o **mesmo nome, domínio e caminho** e com o **prazo no passado**.
5. Porque o cookie é **controlado pelo cliente**: qualquer pessoa poderia alterar o valor. O estado de login pertence à **sessão**.
6. Apenas o **identificador** da sessão (por padrão, no cookie `PHPSESSID`).
7. Para descartar o identificador antigo e impedir que alguém que o conhecesse (*session fixation*) assuma a sessão já autenticada.
8. **Autenticação** = quem é o usuário (falha → `401`); **autorização** = o que ele pode fazer (falha → `403`).
9. Porque o *salt* é aleatório a cada chamada. Para comparar, use **`password_verify()`**, nunca `===`.
10. Um **site externo** induz o navegador de um usuário logado a fazer uma ação indesejada. O **token** da sessão, conferido no back-end, garante que a requisição veio da própria aplicação.
11. Porque a requisição pode ser montada sem passar pela interface. A verificação precisa estar no **back-end**.
12. Porque o array `$users` vive **só na memória** durante uma requisição: na seguinte, `dtb.php` recarrega com o usuário de exemplo. Falta gravar no **banco de dados**.

</details>

---

## 🗺️ Checklist de Estudos

- [ ] Criar, ler, validar e remover cookies com `setcookie()` e `$_COOKIE`
- [ ] Diferenciar cookie comum de sessão
- [ ] Iniciar sessões com `session_start()` e usar `$_SESSION`
- [ ] Configurar o cookie de sessão (`httponly`, `samesite`, `secure` em HTTPS) e o *strict mode*
- [ ] Regenerar o ID após o login e implementar o logout completo
- [ ] Autenticar com `password_verify()`
- [ ] Proteger páginas com verificação de sessão (`401`) e de permissão (`403`)
- [ ] Gerar e verificar token CSRF com `random_bytes()` e `hash_equals()`
- [ ] Explicar o papel do HTTPS para senhas e sessões
- [ ] Iniciar o projeto do módulo: tabela `alunos`, cadastro e listagem com PDO

---

## 🔗 Links Úteis

- [`setcookie()` — php.net](https://www.php.net/manual/pt_BR/function.setcookie.php)
- [`$_COOKIE` — php.net](https://www.php.net/manual/pt_BR/reserved.variables.cookies.php)
- [MDN — Cookies HTTP](https://developer.mozilla.org/pt-BR/docs/Web/HTTP/Cookies)
- [Sessões — php.net](https://www.php.net/manual/pt_BR/book.session.php)
- [`session_start()`](https://www.php.net/manual/pt_BR/function.session-start.php) · [`session_regenerate_id()`](https://www.php.net/manual/pt_BR/function.session-regenerate-id.php) · [`session_destroy()`](https://www.php.net/manual/pt_BR/function.session-destroy.php)
- [`session_set_cookie_params()` — php.net](https://www.php.net/manual/pt_BR/function.session-set-cookie-params.php)
- [`password_hash()`](https://www.php.net/manual/pt_BR/function.password-hash.php) · [`password_verify()`](https://www.php.net/manual/pt_BR/function.password-verify.php) · [`password_needs_rehash()`](https://www.php.net/manual/pt_BR/function.password-needs-rehash.php)
- [`hash_equals()` — php.net](https://www.php.net/manual/pt_BR/function.hash-equals.php)
- [MDN — TLS (Transport Layer Security)](https://developer.mozilla.org/pt-BR/docs/Glossary/TLS)
- [MDN — Strict-Transport-Security (HSTS)](https://developer.mozilla.org/pt-BR/docs/Web/HTTP/Reference/Headers/Strict-Transport-Security)
- [OWASP — Cheat Sheet Series](https://cheatsheetseries.owasp.org/)
- [OWASP — Session Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html)
- [OWASP — Password Storage Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html)
- [OWASP — CSRF Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)
- [OWASP — XSS Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html)

---

## 💡 Dicas de ouro

> **Cookie guarda preferência; sessão guarda identidade.** O que é de segurança fica no servidor.

> **`session_start()` antes de qualquer saída.** Ele também envia um cookie na resposta.

> **Senha só em hash.** `password_hash()` no cadastro, `password_verify()` no login.

> **Login novo, ID novo.** `session_regenerate_id(true)` logo após autenticar.

> **Autenticação é quem; autorização é o quê.** Verifique as duas no back-end.

> **Proteja a ação, não o botão.** Esconder a interface não impede a requisição.

---

*Recap produzido para a turma da Aula 19 — Módulo 5 · Desenvolvimento Web com PHP.*  
*Professor: Luis Felipe Araujo Lima*
