<?php
// novo.php — formulário para cadastrar um produto.
require __DIR__ . '/validar.php';

$token = csrfToken();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja PDO — Novo produto</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <header class="topo">
        <a class="marca" href="index.php">Loja PDO</a>
        <a class="botao botao--contorno" href="index.php">Voltar</a>
    </header>

    <main class="conteudo conteudo--estreito">
        <section class="cartao">
            <p class="selo">Novo produto</p>
            <h1>Cadastrar produto</h1>
            <p class="subtitulo">O nome e o preço também são validados no servidor antes do INSERT.</p>

            <form method="post" action="salvar.php" class="formulario">
                <input type="hidden" name="csrf" value="<?= e($token) ?>">

                <p>
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" maxlength="100" required autofocus>
                </p>

                <p>
                    <label for="preco">Preço (R$)</label>
                    <input type="number" id="preco" name="preco" min="0" step="0.01" required>
                </p>

                <div class="acoes-form">
                    <button class="botao botao--primario" type="submit">Salvar produto</button>
                    <a class="botao botao--contorno" href="index.php">Cancelar</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
