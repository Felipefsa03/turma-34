# Padaria da Vila — Aula 20 (PDO + MySQL)

Atividade de cadastro e login de clientes com pedido em sessão. Nesta versão,
os clientes ficam no **MySQL** e são acessados com **PDO** e prepared
statements; o visual e os formulários continuam iguais.

## Requisitos

- PHP 8+ com `pdo_mysql`
- MySQL ou MariaDB

```bash
php -v
php --ri pdo_mysql
```

## 1. Crie o banco

```bash
mysql -u root -p < schema.sql
```

O script cria o banco `padaria`, a tabela `clientes` e os usuários de teste
(migrados do antigo `usuarios.php`).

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

- <http://localhost:8000/Aula20/padaria/index.html>

## Usuário de teste

- E-mail: `bruno@padaria.com`
- Senha: `123456`

## Arquivos alterados

| Arquivo | Mudança |
|---|---|
| `conexao.php` | novo: conexão PDO com o banco `padaria` |
| `schema.sql` | novo: banco, tabela `clientes` e dados de teste |
| `dtb.php` | funções `buscarClientes`, `buscarClientePorEmail` e `salvarCliente` agora usam PDO |
| `cadastro.php` | valida e faz `INSERT` parametrizado |
| `login.php` | busca por e-mail e confere a senha com `password_verify()` |
| `usuarios.php` | removido: não é mais usado |
