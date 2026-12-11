<?php
// cadastro.php — recebe o formulário, valida os dados e salva o novo hóspede.
include 'comum.php';
include 'dtb.php';

$nome  = campoTexto('nome');
$email = strtolower(campoTexto('email'));
$senha = campoTexto('senha');

// Validação: nunca confie direto no que chega por POST (slide 11)
$erros = [];

if ($nome === '') {
    $erros[] = 'O nome é obrigatório.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = 'Informe um e-mail válido.';
}
if (strlen($senha) < 6) {
    $erros[] = 'A senha precisa ter pelo menos 6 caracteres.';
}

$hospedes = buscarHospedes($arquivoDeHospedes, $hospedeDeTeste);
if (buscarHospedePorEmail($hospedes, $email) !== null) {
    $erros[] = 'Este e-mail já está cadastrado.';
}

// Sem erros: salva o hóspede com a senha em hash e manda para o login
if ($erros === []) {
    $novoHospede = [
        'nome'  => $nome,
        'email' => $email,
        'senha' => password_hash($senha, PASSWORD_DEFAULT),
    ];

    if (salvarHospede($arquivoDeHospedes, $hospedes, $novoHospede)) {
        redirecionar('login.html');
    }

    $erros[] = 'Não foi possível salvar o cadastro. Tente novamente.';
}

// Com erros: exibe a lista e um link de volta
http_response_code(400);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Lumiar — Cadastro</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <main class="cartao">
        <p class="marca">Hotel Lumiar</p>
        <h1>Cadastro não realizado</h1>
        <div class="divisor"><span></span></div>

        <ul class="lista-erros">
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
        </ul>

        <div class="rodape">
            <p><a href="cadastro.html">Voltar ao cadastro</a></p>
        </div>
    </main>
</body>
</html>
