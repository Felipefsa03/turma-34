<?php


    $host = "localhost";
    $banco = "projeto_imc";
    $usuario = "root";
    $senha = "";


    try {

        $dsn = "mysql:host=$host;dbname=$banco;charset=utf8mb4";
        $pdo = new PDO($dsn, $usuario, $senha);
        $pdo->setAttribute(PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION);
        echo "Conexão com o banco de dados realizada com sucesso!";
        
    } catch (PDOException $e) {

        echo "Erro: " . $e->getMessage();
        die("Erro ao conectar ao banco.");
    }