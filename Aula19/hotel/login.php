<?php
// login.php — confere e-mail e senha e abre a sessão do hóspede.
include 'comum.php';
include 'dtb.php';

$email = strtolower(campoTexto('email'));
$senha = campoTexto('senha');

$hospede = buscarHospedePorEmail(buscarHospedes($arquivoDeHospedes, $hospedeDeTeste), $email);

// A senha digitada só pode ser conferida contra o hash com password_verify()
if ($hospede !== null && password_verify($senha, $hospede['senha'])) {
    session_regenerate_id(true);            // novo identificador depois do login (slide 30)

    $_SESSION['hospede'] = [                // a sessão guarda a identidade, nunca a senha
        'nome'  => $hospede['nome'],
        'email' => $hospede['email'],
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
    <title>Hotel Lumiar — Login</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <main class="cartao">
        <p class="marca">Hotel Lumiar</p>
        <h1>Não foi possível entrar</h1>
        <div class="divisor"><span></span></div>

        <p class="mensagem-erro"><?= htmlspecialchars($erro) ?></p>

        <div class="rodape">
            <p><a href="login.html">Tentar novamente</a> · <a href="cadastro.html">Cadastre-se</a></p>
        </div>
    </main>
</body>
</html>
