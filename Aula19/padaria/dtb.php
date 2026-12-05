<?php
// dtb.php — o "banco de dados" do exercício.
//
// Os clientes ficam no arquivo usuarios.php, criado na primeira vez que alguém se cadastra.
// Esse arquivo devolve um array quando é incluído, então não pode ser lido pelo navegador.
// Em um projeto real, esses dados estariam em um banco de dados consultado com PDO.

$arquivoDeClientes = __DIR__ . '/usuarios.php';

// Cliente de teste: é o único usuário enquanto nenhum cadastro foi feito.
$clienteDeTeste = [
    'nome'  => 'Bruno Nunes',
    'email' => 'bruno@padaria.com',
    'senha' => password_hash('123456', PASSWORD_DEFAULT),
];

// Devolve todos os clientes: os salvos no arquivo ou, se o arquivo ainda não existe, só o de teste.
function buscarClientes(string $arquivo, array $clienteDeTeste): array
{
    if (!file_exists($arquivo)) {
        return [$clienteDeTeste];
    }

    $clientes = include $arquivo;

    return is_array($clientes) ? $clientes : [$clienteDeTeste];
}

// Procura um cliente pelo e-mail. Devolve null quando não encontra.
function buscarClientePorEmail(array $clientes, string $email): ?array
{
    foreach ($clientes as $cliente) {
        if ($cliente['email'] === $email) {
            return $cliente;
        }
    }

    return null;
}

// Acrescenta um cliente à lista e salva a lista no arquivo. Devolve false se não conseguir salvar.
function salvarCliente(string $arquivo, array $clientes, array $novo): bool
{
    $clientes[] = $novo;

    // Conteúdo do arquivo: "<?php return [ ... ];"
    $conteudo = '<?php return ' . var_export($clientes, true) . ';' . PHP_EOL;

    return file_put_contents($arquivo, $conteudo, LOCK_EX) !== false;
}
