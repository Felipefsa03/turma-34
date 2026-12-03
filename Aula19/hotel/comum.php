<?php
// comum.php — inicialização comum aos scripts PHP do exercício.
// Inclua este arquivo no topo de cada script, antes de qualquer saída (echo ou HTML),
// porque ele envia o cookie da sessão na resposta.

// Cookie de sessão mais seguro (slide 29). Em HTTPS, acrescente 'secure' => true.
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// Lê um campo de texto enviado por POST: remove os espaços das pontas e ignora
// valores que não sejam string (por exemplo, um campo enviado como "nome[]").
function campoTexto(string $campo): string
{
    $valor = $_POST[$campo] ?? '';

    return is_string($valor) ? trim($valor) : '';
}

// Redireciona para outra página e encerra o script. O exit é importante: sem ele,
// o script continuaria rodando depois de definir o redirecionamento.
function redirecionar(string $destino): void
{
    header('Location: ' . $destino);
    exit;
}
