<?php
// area.php — página restrita: só quem está logado pode ver e pedir reservas.
include 'comum.php';

// Controle de acesso (slide 31): sem hóspede na sessão, volta para o login
if (empty($_SESSION['hospede'])) {
    redirecionar('login.html');
}

// Uma data é válida quando está no formato "2026-12-10" e existe no calendário
function dataValida(string $data): bool
{
    $partes = explode('-', $data);          // "2026-12-10" vira [ano, mês, dia]

    if (strlen($data) !== 10 || count($partes) !== 3) {
        return false;
    }

    return checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0]);
}

// Formulário enviado: valida e guarda a reserva na sessão
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entrada = campoTexto('entrada');
    $saida   = campoTexto('saida');
    $pessoas = filter_input(INPUT_POST, 'pessoas', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 6],
    ]);

    $reservaValida = dataValida($entrada)
        && dataValida($saida)
        && $saida > $entrada
        && $pessoas !== false
        && $pessoas !== null;

    if ($reservaValida) {
        $_SESSION['reservas'][] = [
            'entrada' => $entrada,
            'saida'   => $saida,
            'pessoas' => $pessoas,
        ];
    } else {
        $_SESSION['erroDeReserva'] = 'Confira as datas (a saída precisa ser depois da entrada) e o número de hóspedes (de 1 a 6).';
    }

    redirecionar('area.php');               // recarrega a página sem reenviar o formulário
}

// Mensagem de erro guardada na sessão: aparece uma vez e já é removida
$erro = $_SESSION['erroDeReserva'] ?? '';
unset($_SESSION['erroDeReserva']);

$reservas = $_SESSION['reservas'] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Lumiar — Área do hóspede</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <main class="cartao cartao--largo">
        <p class="marca">Hotel Lumiar</p>
        <h1>Área do hóspede</h1>
        <p class="saudacao">Olá, <?= htmlspecialchars($_SESSION['hospede']['nome']) ?>!</p>
        <div class="divisor"><span></span></div>

        <h2>Nova reserva</h2>

        <?php if ($erro !== ''): ?>
            <p class="mensagem-erro"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <form action="area.php" method="post">
            <p>
                <label for="entrada">Entrada:</label>
                <input type="date" id="entrada" name="entrada" required>
            </p>
            <p>
                <label for="saida">Saída:</label>
                <input type="date" id="saida" name="saida" required>
            </p>
            <p>
                <label for="pessoas">Hóspedes:</label>
                <input type="number" id="pessoas" name="pessoas" min="1" max="6" required>
            </p>
            <button type="submit">Solicitar reserva</button>
        </form>

        <h2>Minhas reservas</h2>

        <?php if ($reservas === []): ?>
            <p>Nenhuma reserva ainda.</p>
        <?php else: ?>
            <div class="tabela-wrap">
                <table>
                    <tr>
                        <th>Entrada</th>
                        <th>Saída</th>
                        <th>Hóspedes</th>
                    </tr>
                    <?php foreach ($reservas as $reserva): ?>
                        <tr>
                            <td><?= htmlspecialchars($reserva['entrada']) ?></td>
                            <td><?= htmlspecialchars($reserva['saida']) ?></td>
                            <td><?= $reserva['pessoas'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endif; ?>

        <div class="rodape">
            <p><a href="logout.php">Sair</a></p>
        </div>
    </main>
</body>
</html>
