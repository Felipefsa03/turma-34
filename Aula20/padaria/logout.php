<?php
// logout.php — encerra a sessão do cliente.
include 'comum.php';

// Logout em três passos (slide 29): limpar, expirar o cookie e invalidar a sessão
$_SESSION = [];                                    // 1. limpa os dados da sessão atual

$parametros = session_get_cookie_params();         // 2. expira o cookie de sessão no navegador
setcookie(session_name(), '', time() - 42000, $parametros['path'], $parametros['domain'], $parametros['secure'], $parametros['httponly']);

session_destroy();                                 // 3. invalida a sessão no servidor

redirecionar('index.html');
