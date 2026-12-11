<?php
// dtb.php — acesso aos clientes no MySQL usando PDO (Aula 20).
//
// As funções mantêm os nomes usados pelo cadastro e pelo login, mas agora
// consultam a tabela `clientes` com prepared statements em vez de ler e
// escrever o arquivo usuarios.php.

require_once __DIR__ . '/conexao.php';

// Devolve todos os clientes cadastrados, em ordem de ID.
function buscarClientes(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT id, nome, email, senha FROM clientes ORDER BY id');

    return $stmt->fetchAll();
}

// Procura um cliente pelo e-mail. Devolve null quando não encontra.
function buscarClientePorEmail(PDO $pdo, string $email): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id, nome, email, senha FROM clientes WHERE email = :email LIMIT 1'
    );
    $stmt->execute(['email' => $email]);

    $cliente = $stmt->fetch();

    return $cliente === false ? null : $cliente;
}

// Insere um novo cliente. Devolve false se o banco recusar o cadastro.
function salvarCliente(PDO $pdo, array $novo): bool
{
    $stmt = $pdo->prepare(
        'INSERT INTO clientes (nome, email, senha) VALUES (:nome, :email, :senha)'
    );

    try {
        $stmt->execute([
            'nome'  => $novo['nome'],
            'email' => $novo['email'],
            'senha' => $novo['senha'],
        ]);

        return true;
    } catch (PDOException $e) {
        // O e-mail tem índice UNIQUE; uma corrida entre dois cadastros pode
        // chegar aqui mesmo depois da verificação feita pelo cadastro.php.
        error_log('PDO ao salvar cliente: ' . $e->getMessage());

        return false;
    }
}
