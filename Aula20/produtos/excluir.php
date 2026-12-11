<?php
// excluir.php — recebe POST, valida o CSRF e executa o DELETE com WHERE.
require __DIR__ . '/conexao.php';
require __DIR__ . '/validar.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    encerrarComErro(405, 'Esta ação só pode ser feita por POST.');
}

if (!csrfValido()) {
    encerrarComErro(403, 'Sessão expirada ou token inválido. Recarregue a página e tente novamente.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    encerrarComErro(400, 'ID inválido.');
}

try {
    $stmt = $pdo->prepare('DELETE FROM produtos WHERE id = :id');
    $stmt->execute(['id' => $id]);

    if ($stmt->rowCount() === 1) {
        definirFlash('Produto #' . $id . ' excluído com sucesso.');
    } else {
        definirFlash('Nenhum produto foi encontrado com o ID #' . $id . '.', 'erro');
    }

    header('Location: index.php');
    exit;
} catch (PDOException $e) {
    error_log('PDO ao excluir produto: ' . $e->getMessage());
    encerrarComErro(500, 'Erro interno ao excluir o produto. Tente novamente mais tarde.');
}
