<?php
// login.php — confere e-mail e senha e abre a sessão do cliente.
include 'comum.php';
include 'dtb.php';   // inclui conexao.php e as funções de acesso ao banco

$email = strtolower(campoTexto('email'));
$senha = campoTexto('senha');

$cliente = null;
$erro    = '';

try {
    $cliente = buscarClientePorEmail($pdo, $email);
} catch (PDOException $e) {
    error_log('PDO ao buscar cliente no login: ' . $e->getMessage());
    http_response_code(500);
    $erro = 'Não foi possível entrar agora. Tente novamente mais tarde.';
}

// A senha digitada só pode ser conferida contra o hash com password_verify()
if ($cliente !== null && password_verify($senha, $cliente['senha'])) {
    session_regenerate_id(true);            // novo identificador depois do login (slide 30)

    $_SESSION['cliente'] = [                // a sessão guarda a identidade, nunca a senha
        'nome'  => $cliente['nome'],
        'email' => $cliente['email'],
    ];

    redirecionar('area.php');
}

if ($erro === '') {
    // Falha no login: mensagem única, que não revela se o e-mail existe
    $erro = 'E-mail ou senha incorretos.';
    http_response_code(401);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Padaria da Vila — Login</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body class="pagina-simples">
    <main class="cartao-simples">
        <img class="detalhe" src="img/produto-pao.jpg" alt="Pães franceses frescos">
        <p class="marca">Padaria da Vila</p>
        <h1>Não foi possível entrar</h1>

        <p class="mensagem-erro"><?= htmlspecialchars($erro) ?></p>

        <div class="rodape">
            <p><a href="login.html">Tentar novamente</a> · <a href="cadastro.html">Cadastre-se</a></p>
        </div>
    </main>
</body>
</html>
