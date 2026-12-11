<?php
// conexao.php — conexão PDO compartilhada da Padaria da Vila (Aula 20).
//
// O DSN informa o driver, o servidor, o banco e o charset. As credenciais vêm
// do ambiente (DB_USER / DB_PASS). Sem elas, usamos o padrão local do XAMPP:
// usuário "root" sem senha. Nunca coloque senhas reais no código versionado.

$dsn = 'mysql:host=localhost;dbname=padaria;charset=utf8mb4';

$dbUser = getenv('DB_USER');
$dbPass = getenv('DB_PASS');

$dbUser = ($dbUser === false || $dbUser === '') ? 'root' : $dbUser;
$dbPass = ($dbPass === false) ? '' : $dbPass;

$opcoes = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $opcoes);
} catch (PDOException $e) {
    // Log protegido; o usuário recebe apenas uma mensagem genérica.
    error_log('Falha na conexão PDO: ' . $e->getMessage());
    http_response_code(500);
    exit('Falha na conexão com o banco de dados. Verifique o MySQL, o banco "padaria" e as credenciais.');
}
