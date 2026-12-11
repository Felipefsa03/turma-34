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
    <link rel="stylesheet" href="estilo.css">
</head>
<body class="pagina-area">
    <header class="topo topo--area">
        <a class="logotipo" href="index.html">
            <svg class="logo-icone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 21V8"/>
                <path d="M12 8c0-2 1.5-3.5 3.5-3.5C15.5 6.5 14 8 12 8Z"/>
                <path d="M12 8C12 6 10.5 4.5 8.5 4.5 8.5 6.5 10 8 12 8Z"/>
                <path d="M12 12c0-2 1.5-3.5 3.5-3.5C15.5 10.5 14 12 12 12Z"/>
                <path d="M12 12C12 10 10.5 8.5 8.5 8.5 8.5 10.5 10 12 12 12Z"/>
                <path d="M12 16c0-2 1.5-3.5 3.5-3.5C15.5 14.5 14 16 12 16Z"/>
                <path d="M12 16c0-2-1.5-3.5-3.5-3.5C8.5 14.5 10 16 12 16Z"/>
            </svg>
            <span>Padaria da Vila</span>
        </a>
        <a class="botao botao--contorno botao--pequeno" href="logout.php">Sair</a>
    </header>

    <main class="area">
        <section class="banner">
            <img src="img/vitrine-padaria.jpg" alt="Mesa da padaria com pães, sonhos, bolo de fubá e café">
            <div class="banner-texto">
                <p class="selo">Área do cliente</p>
                <h1>Olá, <?= htmlspecialchars($_SESSION['cliente']['nome']) ?>!</h1>
                <p>Monte o seu pedido escolhendo os itens do cardápio. O total é calculado automaticamente.</p>
            </div>
        </section>

        <div class="area-grade">
            <section class="painel">
                <h2>Monte o seu pedido</h2>
                <p class="subtitulo">Escolha um produto e a quantidade desejada.</p>

                <?php if ($erro !== ''): ?>
                    <p class="mensagem-erro"><?= htmlspecialchars($erro) ?></p>
                <?php endif; ?>

                <form action="area.php" method="post">
                    <p>
                        <label for="produto">Produto:</label>
                        <select id="produto" name="produto" required>
                            <?php foreach ($cardapio as $chave => $item): ?>
                                <option value="<?= htmlspecialchars($chave) ?>">
                                    <?= htmlspecialchars($item['nome']) ?> — R$ <?= number_format($item['preco'], 2, ',', '.') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </p>
                    <p>
                        <label for="quantidade">Quantidade:</label>
                        <input type="number" id="quantidade" name="quantidade" min="1" max="50" value="1" required>
                    </p>
                    <button type="submit">Adicionar ao pedido</button>
                </form>
            </section>

            <section class="painel">
                <h2>Meu pedido</h2>

                <?php if ($linhas === []): ?>
                    <p class="vazio">Nenhum item ainda.</p>
                <?php else: ?>
                    <div class="tabela-wrap">
                        <table>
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
                    </div>

                    <form class="form-limpar" action="area.php" method="post">
                        <input type="hidden" name="acao" value="limpar">
                        <button type="submit">Limpar pedido</button>
                    </form>
                <?php endif; ?>
            </section>
        </div>
    </main>
</body>
</html>
