<?php
include 'dtb.php';
include 'cadastro.php';

if ($_POST) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Se o nome fornecido for vazio, exibe uma mensagem de erro
    if (empty($nome)) {
        echo "O campo nome é obrigatório.";
    } else {
        // Se o nome não estiver vazio, insere os dados no array Aula19/login/dtb.php 

        $users[] = [
            "username" => $nome,
            "email" => $email,
            "password" => password_hash($senha, PASSWORD_DEFAULT)
        ];
        header('Location: login.php');
        exit;
    };
    
}

?>