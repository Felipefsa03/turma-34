<!-- Esse arquivo é responsável pela LOGICA/REGRAS DE NEGOCIO do sistema,
 ou seja, ele é responsável por receber os dados do formulário,
  validar e salvar no banco de dados. -->

<?php

require_once 'conexao.php';

$nome = $_POST['nome'];
$peso = $_POST['peso'];
$alturaCM = $_POST['altura'];


// altura em metros
$alturaM = $alturaCM / 100; 

// calculo imc
$imc = $peso / ($alturaM * $alturaM);


$sql = "INSERT INTO usuarios (nome, peso, altura, imc) 
    VALUES (:nome, :peso, :altura, :imc)";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(':nome', $nome);
$stmt->bindValue(':peso', $peso);
$stmt->bindValue(':altura', $alturaCM);
$stmt->bindValue(':imc', $imc);

$stmt->execute();

echo "<h1>Cadastro realizado com sucesso!</h1>";

