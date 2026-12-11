<?php
// editar.php — busca o produto por ID e mostra o formulário preenchido.
require __DIR__ . '/conexao.php';
require __DIR__ . '/validar.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    encerrarComErro(400, 'ID inválido. Informe um número inteiro positivo.');
}

try {
    $stmt = $pdo->prepare(
        'SELECT id, nome, preco FROM produtos WHERE id = :id LIMIT 1'
    );
    $stmt->execute(['id' => $id]);
    $produto = $stmt->fetch();
} catch (PDOException $e) {
    error_log('PDO ao buscar produto: ' . $e->getMessage());
    encerrarComErro(500, 'Erro interno ao carregar o produto. Tente novamente mais tarde.');
}

if ($produto === false) {
    encerrarComErro(404, 'Produto não encontrado.');
}

$token = csrfToken();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja PDO — Editar produto</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <header class="topo">
        <a class="marca" href="index.php">Loja PDO</a>
        <a class="botao botao--contorno" href="index.php">Voltar</a>
    </header>

    <main class="conteudo conteudo--estreito">
        <section class="cartao">
            <p class="selo">Editar produto #<?= (int) $produto['id'] ?></p>
            <h1>Alterar produto</h1>
            <p class="subtitulo">O ID viaja em um campo oculto; o UPDATE usa WHERE id = :id.</p>

            <form method="post" action="atualizar.php" class="formulario">
                <input type="hidden" name="csrf" value="<?= e($token) ?>">
                <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">

                <p>
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" maxlength="100" value="<?= e($produto['nome']) ?>" required autofocus>
                </p>

                <p>
                    <label for="preco">Preço (R$)</label>
                    <input type="number" id="preco" name="preco" min="0" step="0.01" value="<?= e($produto['preco']) ?>" required>
                </p>

                <div class="acoes-form">
                    <button class="botao botao--primario" type="submit">Atualizar produto</button>
                    <a class="botao botao--contorno" href="index.php">Cancelar</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
