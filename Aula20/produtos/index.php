<?php
// index.php — lista os produtos, com busca por nome (LIKE parametrizado).
require __DIR__ . '/conexao.php';
require __DIR__ . '/validar.php';

$termo = trim(is_string($_GET['q'] ?? '') ? $_GET['q'] : '');
$erro  = '';

try {
    if ($termo === '') {
        // SQL fixo: query() é suficiente e não recebe entrada externa.
        $produtos = $pdo->query(
            'SELECT id, nome, preco FROM produtos ORDER BY id'
        )->fetchAll();
    } else {
        // Entrada externa: prepare() + execute() com o termo separado do SQL.
        $stmt = $pdo->prepare(
            'SELECT id, nome, preco FROM produtos WHERE nome LIKE ? ORDER BY id'
        );
        $stmt->execute(['%' . $termo . '%']);
        $produtos = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log('PDO ao listar produtos: ' . $e->getMessage());
    http_response_code(500);
    $produtos = [];
    $erro = 'Não foi possível carregar os produtos. Tente novamente mais tarde.';
}

$flash = consumirFlash();
$token = csrfToken();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja PDO — Produtos</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <header class="topo">
        <a class="marca" href="index.php">Loja PDO</a>
        <a class="botao botao--primario" href="novo.php">+ Novo produto</a>
    </header>

    <main class="conteudo">
        <section class="cabecalho">
            <div>
                <p class="selo">Aula 20 · PDO + MySQL</p>
                <h1>Produtos</h1>
                <p class="subtitulo">Cadastre, busque, edite e exclua registros com prepared statements.</p>
            </div>

            <form class="busca" method="get" action="index.php">
                <label class="sr-only" for="q">Buscar por nome</label>
                <input type="search" id="q" name="q" value="<?= e($termo) ?>" placeholder="Buscar por nome...">
                <button class="botao botao--contorno" type="submit">Buscar</button>
                <?php if ($termo !== ''): ?>
                    <a class="link-limpar" href="index.php">Limpar</a>
                <?php endif; ?>
            </form>
        </section>

        <?php if ($flash !== null): ?>
            <p class="mensagem mensagem--<?= e($flash['tipo']) ?>"><?= e($flash['mensagem']) ?></p>
        <?php endif; ?>

        <?php if ($erro !== ''): ?>
            <p class="mensagem mensagem--erro"><?= e($erro) ?></p>
        <?php endif; ?>

        <section class="cartao">
            <?php if ($produtos === []): ?>
                <p class="vazio">
                    <?= $termo === ''
                        ? 'Nenhum produto cadastrado ainda.'
                        : 'Nenhum produto encontrado para “' . e($termo) . '”.' ?>
                </p>
            <?php else: ?>
                <div class="tabela-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Produto</th>
                                <th>Preço</th>
                                <th class="acoes-col">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produtos as $p): ?>
                                <tr>
                                    <td class="id"><?= (int) $p['id'] ?></td>
                                    <td><?= e($p['nome']) ?></td>
                                    <td class="preco">R$ <?= e(number_format((float) $p['preco'], 2, ',', '.')) ?></td>
                                    <td class="acoes">
                                        <a class="botao botao--pequeno botao--contorno" href="editar.php?id=<?= (int) $p['id'] ?>">Editar</a>
                                        <form method="post" action="excluir.php" class="form-excluir" onsubmit="return confirm('Excluir este produto? Esta ação não pode ser desfeita.');">
                                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                            <input type="hidden" name="csrf" value="<?= e($token) ?>">
                                            <button class="botao botao--pequeno botao--perigo" type="submit">Excluir</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <p class="resumo">
                    <?= count($produtos) ?> produto<?= count($produtos) === 1 ? '' : 's' ?>
                    <?= $termo === '' ? ' no total.' : ' encontrado' . (count($produtos) === 1 ? '' : 's') . '.' ?>
                </p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
