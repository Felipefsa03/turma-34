<?php
// login.php — confere e-mail e senha e abre a sessão do cliente.
include 'comum.php';
include 'dtb.php';

$email = strtolower(campoTexto('email'));
$senha = campoTexto('senha');

$cliente = buscarClientePorEmail(buscarClientes($arquivoDeClientes, $clienteDeTeste), $email);

// A senha digitada só pode ser conferida contra o hash com password_verify()
if ($cliente !== null && password_verify($senha, $cliente['senha'])) {
    session_regenerate_id(true);            // novo identificador depois do login (slide 30)

    $_SESSION['cliente'] = [                // a sessão guarda a identidade, nunca a senha
        'nome'  => $cliente['nome'],
        'email' => $cliente['email'],
    ];

    redirecionar('area.php');
}

// Falha no login: mensagem única, que não revela se o e-mail existe
$erro = 'E-mail ou senha incorretos.';
http_response_code(401);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Padaria da Vila — Login</title>
</head>
<body>
    <h1>Não foi possível entrar</h1>

    <p><?= htmlspecialchars($erro) ?></p>

    <p><a href="login.html">Tentar novamente</a> · <a href="cadastro.html">Cadastre-se</a></p>
</body>
</html>
