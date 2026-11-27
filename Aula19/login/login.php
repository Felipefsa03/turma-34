<?php
include 'dtb.php';

if ($_POST) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    foreach ($users as $user) {
        if ($user['email'] === $email && password_verify($senha, $user['password'])) {
            session_start();
            $_SESSION['email'] = $user['email'];

            header('Location: dtb.php');
            
        }
    }

    echo "Email ou senha incorretos.";
    var_dump($users);
}
?>