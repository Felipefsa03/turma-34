<?php
// salvar.php — recebe o POST, valida os dados e executa o INSERT parametrizado.
require __DIR__ . '/conexao.php';
require __DIR__ . '/validar.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    encerrarComErro(405, 'Esta ação só pode ser feita por POST.');
}

if (!csrfValido()) {
    encerrarComErro(403, 'Sessão expirada ou token inválido. Recarregue a página e tente novamente.');
}

$nome  = lerTexto('nome', $_POST);
$preco = lerTexto('preco', $_POST);

if (!dadosProdutoValidos($nome, $preco)) {
    encerrarComErro(
        400,
        'Dados inválidos. Informe um nome de até 100 caracteres e um preço não negativo com até 2 casas decimais.'
    );
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO produtos (nome, preco) VALUES (?, ?)'
    );
    $stmt->execute([$nome, $preco]);

    $id = (int) $pdo->lastInsertId();
    definirFlash('Produto #' . $id . ' cadastrado com sucesso.');

    header('Location: index.php');
    exit;
} catch (PDOException $e) {
    error_log('PDO ao cadastrar produto: ' . $e->getMessage());
    encerrarComErro(500, 'Erro interno ao salvar o produto. Tente novamente mais tarde.');
}
