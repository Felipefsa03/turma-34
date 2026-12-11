<?php
// validar.php — sessão, validação, escape de saída e utilidades compartilhadas.

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// Escapa qualquer valor para uso seguro em HTML (conteúdo e atributos).
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Lê um campo de texto de um array (POST/GET): ignora arrays e remove espaços.
function lerTexto(string $chave, array $origem): string
{
    $valor = $origem[$chave] ?? '';

    return is_string($valor) ? trim($valor) : '';
}

// Regras do slide 18: nome obrigatório até 100 caracteres e preço não negativo
// com até 8 dígitos inteiros e 2 casas decimais.
function dadosProdutoValidos(string $nome, string $preco): bool
{
    return $nome !== ''
        && mb_strlen($nome) <= 100
        && preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $preco) === 1;
}

// Token CSRF por sessão (aula 19). O mesmo token vai em todos os formulários
// de escrita e é conferido com hash_equals() no back-end.
function csrfToken(): string
{
    if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function csrfValido(): bool
{
    $token = $_POST['csrf'] ?? '';

    return is_string($token) && hash_equals($_SESSION['csrf'] ?? '!', $token);
}

// Mensagem que aparece uma vez na próxima página (após o redirect).
function definirFlash(string $mensagem, string $tipo = 'sucesso'): void
{
    $_SESSION['flash'] = ['mensagem' => $mensagem, 'tipo' => $tipo];
}

function consumirFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return is_array($flash) ? $flash : null;
}

// Página de erro amigável, sem detalhes internos do banco.
function encerrarComErro(int $codigo, string $mensagem): void
{
    http_response_code($codigo);
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Loja PDO — Erro</title>
        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
        <main class="pagina-estreita">
            <section class="cartao">
                <p class="selo">Loja PDO</p>
                <h1>Não foi possível continuar</h1>
                <p class="mensagem mensagem--erro"><?= e($mensagem) ?></p>
                <p><a class="botao botao--contorno" href="index.php">Voltar para a lista</a></p>
            </section>
        </main>
    </body>
    </html>
    <?php
    exit;
}
