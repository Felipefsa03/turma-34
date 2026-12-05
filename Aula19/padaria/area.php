<?php
// area.php — página restrita: só clientes logados podem montar o seu pedido.
include 'comum.php';

// Controle de acesso (slide 31): sem cliente na sessão, volta para o login
if (empty($_SESSION['cliente'])) {
    redirecionar('login.html');
}

// Cardápio da padaria. O produto pedido precisa existir nesta lista (lista permitida, slide 22).
$cardapio = [
    'pao'   => ['nome' => 'Pão francês (unidade)', 'preco' => 0.75],
    'sonho' => ['nome' => 'Sonho',                 'preco' => 3.00],
    'bolo'  => ['nome' => 'Bolo de fubá (fatia)',  'preco' => 4.00],
    'cafe'  => ['nome' => 'Café coado',            'preco' => 3.50],
];

// Formulário enviado: guarda o pedido na sessão
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Botão "Limpar pedido": esvazia a lista guardada na sessão
    if (campoTexto('acao') === 'limpar') {
        $_SESSION['pedido'] = [];
        redirecionar('area.php');
    }

    // Botão "Adicionar": confere o produto e a quantidade antes de guardar
    $produto    = campoTexto('produto');
    $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 50],
    ]);

    if (isset($cardapio[$produto]) && $quantidade !== false && $quantidade !== null) {
        $_SESSION['pedido'][] = [
            'produto'    => $produto,
            'quantidade' => $quantidade,
        ];
    } else {
        $_SESSION['erroDePedido'] = 'Escolha um produto do cardápio e uma quantidade de 1 a 50.';
    }

    redirecionar('area.php');               // recarrega a página sem reenviar o formulário
}

// Mensagem de erro guardada na sessão: aparece uma vez e já é removida
$erro = $_SESSION['erroDePedido'] ?? '';
unset($_SESSION['erroDePedido']);

// Monta as linhas do pedido com nome, quantidade, preço e subtotal de cada item
$linhas = [];
$total  = 0.0;

foreach ($_SESSION['pedido'] ?? [] as $item) {
    if (!isset($cardapio[$item['produto']])) {
        continue;                          // produto que não está mais no cardápio: ignora
    }

    $subtotal = $cardapio[$item['produto']]['preco'] * $item['quantidade'];
    $total += $subtotal;

    $linhas[] = [
        'nome'       => $cardapio[$item['produto']]['nome'],
        'preco'      => $cardapio[$item['produto']]['preco'],
        'quantidade' => $item['quantidade'],
        'subtotal'   => $subtotal,
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Padaria da Vila — Área do cliente</title>
</head>
<body>
    <h1>Área do cliente</h1>
    <p>Olá, <?= htmlspecialchars($_SESSION['cliente']['nome']) ?>!</p>

    <h2>Monte o seu pedido</h2>

    <?php if ($erro !== ''): ?>
        <p style="color: #b00020;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form action="area.php" method="post">
        <p>
            <label for="produto">Produto:</label><br>
            <select id="produto" name="produto" required>
                <?php foreach ($cardapio as $chave => $item): ?>
                    <option value="<?= htmlspecialchars($chave) ?>">
                        <?= htmlspecialchars($item['nome']) ?> — R$ <?= number_format($item['preco'], 2, ',', '.') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="quantidade">Quantidade:</label><br>
            <input type="number" id="quantidade" name="quantidade" min="1" max="50" value="1" required>
        </p>
        <button type="submit">Adicionar ao pedido</button>
    </form>

    <h2>Meu pedido</h2>

    <?php if ($linhas === []): ?>
        <p>Nenhum item ainda.</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>Item</th>
                <th>Quantidade</th>
                <th>Preço unitário</th>
                <th>Subtotal</th>
            </tr>
            <?php foreach ($linhas as $linha): ?>
                <tr>
                    <td><?= htmlspecialchars($linha['nome']) ?></td>
                    <td><?= $linha['quantidade'] ?></td>
                    <td>R$ <?= number_format($linha['preco'], 2, ',', '.') ?></td>
                    <td>R$ <?= number_format($linha['subtotal'], 2, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <th colspan="3">Total</th>
                <th>R$ <?= number_format($total, 2, ',', '.') ?></th>
            </tr>
        </table>

        <form action="area.php" method="post">
            <input type="hidden" name="acao" value="limpar">
            <button type="submit">Limpar pedido</button>
        </form>
    <?php endif; ?>

    <p><a href="logout.php">Sair</a></p>
</body>
</html>
