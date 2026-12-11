<?php
// atualizar.php — revalida os dados, confere se o ID existe e executa o UPDATE.
require __DIR__ . '/conexao.php';
require __DIR__ . '/validar.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    encerrarComErro(405, 'Esta ação só pode ser feita por POST.');
}

if (!csrfValido()) {
    encerrarComErro(403, 'Sessão expirada ou token inválido. Recarregue a página e tente novamente.');
}

$id    = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome  = lerTexto('nome', $_POST);
$preco = lerTexto('preco', $_POST);

if (!$id || $id < 1) {
    encerrarComErro(400, 'ID inválido.');
}

if (!dadosProdutoValidos($nome, $preco)) {
    encerrarComErro(
        400,
        'Dados inválidos. Informe um nome de até 100 caracteres e um preço não negativo com até 2 casas decimais.'
    );
}

try {
    // Confere a existência antes do UPDATE: rowCount() === 0 também pode
    // significar "nada mudou", então o SELECT evita confundir os casos.
    $stmt = $pdo->prepare('SELECT id FROM produtos WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);

    if ($stmt->fetch() === false) {
        encerrarComErro(404, 'Produto não encontrado.');
    }

    $stmt = $pdo->prepare(
        'UPDATE produtos SET nome = :nome, preco = :preco WHERE id = :id'
    );
    $stmt->execute([
        'nome'  => $nome,
        'preco' => $preco,
        'id'    => $id,
    ]);

    definirFlash('Produto #' . $id . ' atualizado com sucesso.');

    header('Location: index.php');
    exit;
} catch (PDOException $e) {
    error_log('PDO ao atualizar produto: ' . $e->getMessage());
    encerrarComErro(500, 'Erro interno ao atualizar o produto. Tente novamente mais tarde.');
}
