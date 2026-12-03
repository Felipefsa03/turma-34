<?php
// dtb.php — o "banco de dados" do exercício.
//
// Os hóspedes ficam no arquivo usuarios.php, criado na primeira vez que alguém se cadastra.
// Esse arquivo devolve um array quando é incluído, então não pode ser lido pelo navegador.
// Em um projeto real, esses dados estariam em um banco de dados consultado com PDO.

$arquivoDeHospedes = __DIR__ . '/usuarios.php';

// Hóspede de teste: é o único usuário enquanto nenhum cadastro foi feito.
$hospedeDeTeste = [
    'nome'  => 'Ana Castro',
    'email' => 'ana@hotel.com',
    'senha' => password_hash('123456', PASSWORD_DEFAULT),
];

// Devolve todos os hóspedes: os salvos no arquivo ou, se o arquivo ainda não existe, só o de teste.
function buscarHospedes(string $arquivo, array $hospedeDeTeste): array
{
    if (!file_exists($arquivo)) {
        return [$hospedeDeTeste];
    }

    $hospedes = include $arquivo;

    return is_array($hospedes) ? $hospedes : [$hospedeDeTeste];
}

// Procura um hóspede pelo e-mail. Devolve null quando não encontra.
function buscarHospedePorEmail(array $hospedes, string $email): ?array
{
    foreach ($hospedes as $hospede) {
        if ($hospede['email'] === $email) {
            return $hospede;
        }
    }

    return null;
}

// Acrescenta um hóspede à lista e salva a lista no arquivo. Devolve false se não conseguir salvar.
function salvarHospede(string $arquivo, array $hospedes, array $novo): bool
{
    $hospedes[] = $novo;

    // Conteúdo do arquivo: "<?php return [ ... ];"
    $conteudo = '<?php return ' . var_export($hospedes, true) . ';' . PHP_EOL;

    return file_put_contents($arquivo, $conteudo, LOCK_EX) !== false;
}
