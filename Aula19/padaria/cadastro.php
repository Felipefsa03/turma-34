<?php
// cadastro.php — recebe o formulário, valida os dados e salva o novo cliente.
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

$clientes = buscarClientes($arquivoDeClientes, $clienteDeTeste);
if (buscarClientePorEmail($clientes, $email) !== null) {
    $erros[] = 'Este e-mail já está cadastrado.';
}

// Sem erros: salva o cliente com a senha em hash e manda para o login
if ($erros === []) {
    $novoCliente = [
        'nome'  => $nome,
        'email' => $email,
        'senha' => password_hash($senha, PASSWORD_DEFAULT),
    ];

    if (salvarCliente($arquivoDeClientes, $clientes, $novoCliente)) {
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
    <title>Padaria da Vila — Cadastro</title>
</head>
<body>
    <h1>Cadastro não realizado</h1>

    <ul>
        <?php foreach ($erros as $erro): ?>
            <li><?= htmlspecialchars($erro) ?></li>
        <?php endforeach; ?>
    </ul>

    <p><a href="cadastro.html">Voltar ao cadastro</a></p>
</body>
</html>
