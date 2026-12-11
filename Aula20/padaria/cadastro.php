<?php
// cadastro.php — recebe o formulário, valida os dados e salva o novo cliente no MySQL.
include 'comum.php';
include 'dtb.php';   // inclui conexao.php e as funções de acesso ao banco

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

// Só consulta o banco se os dados básicos já estão válidos.
if ($erros === []) {
    try {
        if (buscarClientePorEmail($pdo, $email) !== null) {
            $erros[] = 'Este e-mail já está cadastrado.';
        }
    } catch (PDOException $e) {
        error_log('PDO ao consultar cliente: ' . $e->getMessage());
        $erros[] = 'Não foi possível consultar o cadastro agora. Tente novamente mais tarde.';
    }
}

// Sem erros: salva o cliente com a senha em hash e manda para o login
if ($erros === []) {
    $novoCliente = [
        'nome'  => $nome,
        'email' => $email,
        'senha' => password_hash($senha, PASSWORD_DEFAULT),
    ];

    if (salvarCliente($pdo, $novoCliente)) {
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
    <link rel="stylesheet" href="estilo.css">
</head>
<body class="pagina-simples">
    <main class="cartao-simples">
        <img class="detalhe" src="img/produto-bolo.jpg" alt="Fatia de bolo de fubá caseiro">
        <p class="marca">Padaria da Vila</p>
        <h1>Cadastro não realizado</h1>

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
