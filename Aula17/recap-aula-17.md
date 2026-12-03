# 📘 Recap da Aula 17 — Protocolo HTTP e Arquitetura Web (Módulos 5.1 e 5.2)

> **Tema da aula:** *Desenvolvimento Web com PHP — do protocolo HTTP à segurança de aplicações web*
> **Slides trabalhados:** *1 a 9* (abertura do Módulo 5: protocolo HTTP e integração back-end ↔ banco de dados)
> **Módulo:** 5 · Desenvolvimento Web com PHP
> **Público-alvo:** iniciantes, quem faltou e quem quer revisar antes do próximo encontro.

**Objetivo:** abrir o Módulo 5 entendendo a conversa entre navegador e servidor: o **protocolo HTTP**
(ciclo de requisição e resposta, verbos, status codes e headers) e a **divisão de responsabilidades**
entre front-end, back-end PHP e banco de dados. É a base dos próximos encontros, em que o PHP passa a
**receber dados do usuário**, **consultar o banco com PDO** e **manter o usuário conectado com sessões**.

> [!TIP]
> Esta aula foi **expositiva**: todo o conteúdo está nos slides
> **[`Desenvolvimento_Web_com_PHP (1).pptx`](Desenvolvimento_Web_com_PHP%20(1).pptx)**.
> O primeiro exemplo de PHP que usa a requisição está em [`../Aula18/index.php`](../Aula18/index.php).

---

## 🗺️ Mapa da Aula

| Slide | Tópico | O que você aprende |
|:-----:|--------|--------------------|
| 1–2 | [Abertura do Módulo 5](#-abertura-do-módulo-5) | os três objetivos: comunicação, persistência e estado/segurança |
| 3 | [O que é HTTP](#-o-que-é-http) | protocolo cliente-servidor e sem estado |
| 4 | [Ciclo de requisição e resposta](#-ciclo-de-requisição-e-resposta) | navegador → PHP → banco → resposta |
| 5 | [Verbos HTTP](#-verbos-http) | `GET`, `POST`, `PUT`, `PATCH` e `DELETE` |
| 6 | [Status codes](#-status-codes) | famílias `2xx`, `3xx`, `4xx` e `5xx` |
| 7 | [Headers](#-headers) | metadados da requisição e da resposta |
| 8 | [Back-end e banco de dados](#-back-end-e-banco-de-dados) | o papel de cada camada |
| 9 | [Arquitetura em camadas](#-arquitetura-em-camadas) | Controller, Service e Repository |

---

## 🚀 Abertura do Módulo 5

O Módulo 5 se chama **Desenvolvimento Web com PHP** e vai *do protocolo HTTP à segurança de
aplicações web*. Até aqui o curso estudou a linguagem (Módulo 3) e o banco de dados (Módulo 4) por
separado; agora as duas pontas se encontram: o PHP recebe requisições do navegador e conversa com o MySQL.

| Objetivo | Pergunta que responde | Tópicos |
|----------|----------------------|---------|
| **Comunicação web** | como navegador e servidor trocam requisições e respostas? | 5.1 HTTP · 5.2 Integração |
| **Persistência** | como o PHP grava e lê dados em um banco relacional? | 5.3 PDO · 5.4 SQL Injection |
| **Estado e segurança** | como lembrar o usuário entre requisições e proteger a aplicação? | 5.5 Cookies · 5.6 Sessões · 5.7 Segurança |

---

## 🌐 O que é HTTP

**HTTP** (*HyperText Transfer Protocol*) é o **protocolo de aplicação** usado para a comunicação
entre **clientes** (navegador, aplicativo) e **servidores**.

- **Modelo cliente-servidor:** o cliente solicita um recurso; o servidor processa e responde.
- **Sem estado por padrão** (*stateless*): cada requisição é **independente** — o servidor não guarda
  memória das requisições anteriores. **Cookies e sessões** existem para manter o contexto.

Uma requisição e uma resposta em texto, como no slide:

```text
GET /alunos HTTP/1.1          ← linha da requisição: verbo + caminho + versão
Host: exemplo.local           ┐
Accept: application/json      ┘ headers (metadados)

HTTP/1.1 200 OK               ← linha de status: versão + código + frase
Content-Type: application/json

[{"nome":"Ana"}]              ← corpo da resposta
```

---

## 🔄 Ciclo de requisição e resposta

```text
Navegador
   │  1. envia a requisição HTTP
   ▼
Servidor PHP
   │  2. valida e executa
   ▼
Banco de dados        (somente quando a requisição precisa)
   │  3. consulta ou grava
   ▼
Resposta              4. HTML ou JSON, de volta ao navegador
```

| Etapa | Quem | O que faz |
|:-----:|------|-----------|
| 01 | **Navegador** | envia a requisição HTTP |
| 02 | **Servidor PHP** | valida os dados e executa a lógica |
| 03 | **Banco de dados** | consulta ou grava, quando necessário |
| 04 | **Resposta** | devolve ao cliente **HTML** (uma página) ou **JSON** (dados) |

> [!NOTE]
> **Nem toda requisição precisa acessar o banco.** Uma página de contato ou um cálculo simples
> podem ser respondidos apenas pelo PHP.

---

## 📮 Verbos HTTP

O **verbo** (método) informa o que o cliente quer fazer com o recurso:

| Verbo | Para quê | Exemplo |
|:-----:|----------|---------|
| `GET` | **recuperar** recursos | `GET /alunos` |
| `POST` | **enviar dados** para processamento ou criação | `POST /alunos` |
| `PUT` | **substituir** por completo uma representação | `PUT /alunos/10` |
| `PATCH` | aplicar **alterações parciais** | `PATCH /alunos/10` |
| `DELETE` | solicitar a **remoção** | `DELETE /alunos/10` |

> [!IMPORTANT]
> **`GET` não deve alterar dados.** Consultas podem ser repetidas, armazenadas em cache e
> compartilhadas — por isso não podem causar efeito colateral.

> [!NOTE]
> Um formulário HTML só envia `GET` ou `POST` (`<form method="...">`). `PUT`, `PATCH` e `DELETE`
> aparecem em APIs e em clientes como o `fetch` do JavaScript ou o Postman.

---

## 🔢 Status codes

Toda resposta carrega um **código de status** de três dígitos. O primeiro dígito (a família) já diz
o que aconteceu:

| Família | Significado | Exemplos do slide |
|:-------:|-------------|-------------------|
| `2xx` | **sucesso** | `200 OK` · `201 Created` · `204 No Content` |
| `3xx` | **redirecionamento** | `301 Moved Permanently` · `303 See Other` |
| `4xx` | **erro do cliente** | `400` inválido · `401` não autenticado · `403` proibido · `404` ausente |
| `5xx` | **erro do servidor** | `500` erro interno |

Em PHP, o status e os headers são definidos **antes** do corpo:

```php
http_response_code(201);                      // recurso criado
header("Content-Type: application/json");     // o corpo é JSON
echo json_encode([
    "mensagem" => "Criado"
]);
```

> [!TIP]
> Guarde o par que mais confunde: **`401`** = o servidor não sabe **quem você é** (não autenticado);
> **`403`** = ele sabe quem você é, mas você **não pode** (proibido).

---

## 📋 Headers

**Headers** (cabeçalhos) são **metadados** da mensagem: informam formato, autenticação, cache e
outras características.

| Onde | Exemplos | Para quê |
|------|----------|----------|
| **Requisição** | `Accept`, `Authorization`, `Cookie` | o que o cliente aceita, quem ele é, o que ele guarda |
| **Resposta** | `Content-Type`, `Location`, `Set-Cookie` | formato do corpo, para onde ir, cookie a armazenar |

```php
header("Content-Type: application/json");
header("Cache-Control: no-store");
echo json_encode(["ok" => true]);
```

> [!WARNING]
> **Envie os headers antes do corpo.** Em PHP, `header()` precisa ser chamado **antes de qualquer
> `echo`**. Se algo já foi impresso, aparece o aviso *headers already sent* e o header não é enviado.
> A mesma regra vale para `setcookie()` e `session_start()`, vistos mais adiante no módulo.

---

## 🧩 Back-end e banco de dados

O ciclo de requisição e resposta envolve três camadas, cada uma com um papel:

| Camada | Responsabilidade |
|--------|------------------|
| **Front-end** | apresenta a interface e envia dados ao servidor |
| **Back-end PHP** | valida entradas, aplica regras de negócio, verifica permissões e coordena a persistência |
| **Banco de dados** | armazena dados, aplica restrições e executa consultas |

> [!IMPORTANT]
> A validação feita no navegador melhora a experiência do usuário, mas **nunca é suficiente**:
> qualquer pessoa pode contorná-la. **Quem garante a integridade é o back-end**, com apoio das
> restrições do banco (`NOT NULL`, `PRIMARY KEY`, `FOREIGN KEY` — vistas na Aula 15).

---

## 🧱 Arquitetura em camadas

Dentro do back-end, o código também se organiza em camadas. O slide mostra um exemplo de organização:

```text
public/index.php            ← ponto de entrada (recebe a requisição)
   │
src/Controller/Aluno.php    ← Controller
   │
src/Service/Aluno.php       ← Service
   │
src/Repository/Aluno.php    ← Repository
   │
MySQL
```

| Camada | Responsabilidade | Pergunta que responde |
|--------|------------------|----------------------|
| **Controller** | recebe a requisição e define a resposta HTTP | "qual status e qual formato devolvo?" |
| **Service** | centraliza regras de negócio e coordena operações | "essa operação é permitida? faz sentido?" |
| **Repository** | encapsula consultas e acesso ao banco via PDO | "como os dados são buscados ou gravados?" |

**Checkpoint:** onde fica cada frase?

1. "Um aluno não pode ser cadastrado com e-mail repetido." → **Service** (regra de negócio).
2. "`SELECT * FROM alunos WHERE id = :id`" → **Repository** (acesso ao banco).
3. "Se o aluno não existir, responda `404` em JSON." → **Controller** (resposta HTTP).

> [!NOTE]
> Essa separação é uma prévia do padrão **MVC** (*Model-View-Controller*), formalizado mais adiante
> no curso. A ideia central já vale agora: **cada camada tem uma única responsabilidade**.

---

## 🧠 Teste seu conhecimento

1. O que significa dizer que HTTP é um protocolo **sem estado**?
2. Quais são as quatro etapas do ciclo de requisição e resposta? Toda requisição passa pelo banco de dados?
3. Qual verbo você usa para **listar** alunos? E para **criar** um novo aluno?
4. Por que `GET` não deve alterar dados?
5. Qual a diferença entre os status `401` e `403`?
6. O que o código `201 Created` comunica? E o `204 No Content`?
7. Cite um header de requisição e um de resposta.
8. Por que `header()` precisa ser chamado antes de qualquer `echo`?
9. O que faz cada camada: **Controller**, **Service** e **Repository**?
10. Por que a validação feita apenas no front-end não é suficiente?

<details>
<summary>🔎 Clique para ver as respostas</summary>

1. Cada requisição é **independente**: o servidor não guarda memória das requisições anteriores. **Cookies e sessões** mantêm o contexto.
2. Navegador → PHP (valida e executa) → banco (consulta ou grava) → resposta (HTML ou JSON). **Não**: o banco só entra quando a requisição precisa de dados.
3. `GET /alunos` para listar e `POST /alunos` para criar.
4. Porque `GET` serve para **recuperar** recursos; consultas podem ser repetidas e armazenadas em cache, então não podem causar efeito colateral.
5. `401` = **não autenticado** (o servidor não sabe quem você é); `403` = **proibido** (sabe quem você é, mas a ação não é permitida).
6. `201` = um recurso foi **criado**; `204` = a solicitação foi atendida com sucesso, **sem corpo** na resposta.
7. Requisição: `Accept`, `Authorization`, `Cookie`. Resposta: `Content-Type`, `Location`, `Set-Cookie`.
8. Porque os headers viajam **antes do corpo** da resposta; se já houve saída, o PHP não consegue mais enviá-los (*headers already sent*).
9. **Controller**: recebe a requisição e define a resposta. **Service**: regras de negócio. **Repository**: acesso ao banco via PDO.
10. Porque o front-end roda no navegador do usuário, que pode alterá-lo; quem garante a integridade é o **back-end**.

</details>

---

## 🗺️ Checklist de Estudos

- [ ] Explicar o modelo cliente-servidor e por que HTTP é sem estado
- [ ] Desenhar o ciclo requisição → resposta (navegador, PHP, banco e resposta)
- [ ] Associar `GET`, `POST`, `PUT`, `PATCH` e `DELETE` às operações
- [ ] Reconhecer as famílias `2xx`, `3xx`, `4xx` e `5xx` e os códigos `200`, `201`, `400`, `401`, `403`, `404` e `500`
- [ ] Usar `http_response_code()` e `header()` antes do corpo da resposta
- [ ] Diferenciar front-end, back-end e banco de dados
- [ ] Explicar as camadas Controller, Service e Repository

---

## 🔗 Links Úteis

- [MDN — Uma visão geral do HTTP](https://developer.mozilla.org/pt-BR/docs/Web/HTTP/Overview)
- [MDN — Mensagens HTTP (requisição e resposta)](https://developer.mozilla.org/pt-BR/docs/Web/HTTP/Messages)
- [MDN — Métodos de requisição HTTP](https://developer.mozilla.org/pt-BR/docs/Web/HTTP/Methods)
- [MDN — Códigos de status de respostas HTTP](https://developer.mozilla.org/pt-BR/docs/Web/HTTP/Status)
- [MDN — Cabeçalhos HTTP](https://developer.mozilla.org/pt-BR/docs/Web/HTTP/Headers)
- [`http_response_code()` — php.net](https://www.php.net/manual/pt_BR/function.http-response-code.php)
- [`header()` — php.net](https://www.php.net/manual/pt_BR/function.header.php)
- [`json_encode()` — php.net](https://www.php.net/manual/pt_BR/function.json-encode.php)

---

## 💡 Dicas de ouro

> **HTTP é uma conversa de ida e volta.** A requisição leva o pedido; a resposta traz status, headers e corpo.

> **O status code é a primeira coisa a ler.** `2xx` deu certo, `4xx` o cliente errou, `5xx` o servidor falhou.

> **`GET` não altera nada.** Para criar, alterar ou remover, use `POST`, `PUT`, `PATCH` ou `DELETE`.

> **Headers antes do corpo.** Qualquer `echo` antes do `header()` impede o envio.

> **Uma camada, uma responsabilidade.** Controller responde, Service decide, Repository acessa o banco.

---

*Recap produzido para a turma da Aula 17 — Módulo 5 · Desenvolvimento Web com PHP.*  
*Professor: Luis Felipe Araujo Lima*
