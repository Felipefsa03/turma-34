# Projeto `produtos` — Aula 20 (PDO + MySQL)

CRUD completo seguindo os slides 16 a 20: listar, cadastrar, buscar por nome,
editar e excluir produtos com **PDO**, **prepared statements**, validação no
back-end, escape de saída e proteção **CSRF** nas ações de escrita.

## Requisitos

- PHP 8+ com `pdo_mysql`
- MySQL ou MariaDB

Confira o driver:

```bash
php -v
php --ri pdo_mysql
```

## 1. Crie o banco

```bash
mysql -u root -p < schema.sql
```

O script cria o banco `loja_pdo`, a tabela `produtos` e três registros de teste.

## 2. Configure as credenciais

O `conexao.php` lê `DB_USER` e `DB_PASS` do ambiente. Sem essas variáveis, usa
`root` sem senha (padrão do XAMPP).

```bash
export DB_USER=root
export DB_PASS=
```

## 3. Rode o servidor

Na raiz do repositório:

```bash
php -S localhost:8000
```

Acesse:

- <http://localhost:8000/Aula20/produtos/index.php>

## Arquivos

| Arquivo | Função |
|---|---|
| `conexao.php` | conexão PDO com DSN, `ERRMODE_EXCEPTION`, `FETCH_ASSOC` e `EMULATE_PREPARES=false` |
| `schema.sql` | banco, tabela e dados de teste |
| `validar.php` | sessão, validação, CSRF, escape e página de erro |
| `index.php` | listagem, busca `LIKE` parametrizada e ações |
| `novo.php` / `salvar.php` | formulário e `INSERT` |
| `editar.php` / `atualizar.php` | busca por ID e `UPDATE` com `WHERE` |
| `excluir.php` | `DELETE` apenas por `POST`, com CSRF |
| `estilo.css` | interface do CRUD |

## Testes rápidos

- Busque por `Mouse`, `mou` e `%`.
- Cadastre um produto com nome vazio, preço negativo, `abc` e `1.234`.
- Abra `editar.php?id=99999` e `editar.php?id=abc`.
- Envie `GET` para `excluir.php` e confira o `405`.
- Remova o campo `csrf` do formulário e confira o `403`.
