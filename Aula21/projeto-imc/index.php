<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de IMC</title>
</head>
<body>
    <h1>Calculadora de IMC</h1>
    <form action="cadastrar.php" method="post">
        <!-- Padrão de formulario com label's recqueridos pelo usuário -->
        <label>Nome: </label>
        <input type="text" name="nome" required>
        <br><br>

        <label>peso(kg): </label>
        <input type="number" name="peso" required>
        <br><br>


        <label>altura(cm): </label>
        <input type="number" name="altura" required>
        <br><br>

        <input type="submit" value="Calcular">
    </form>
</body>
</html>