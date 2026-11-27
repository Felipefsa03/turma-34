<!-- Um Sistema:
- Request:
    - Validação de maioridade   
        Get (pegar) ID do usuario, requerir uma buscar por esse ID no banco de dados. 

- Response: 
    - Se o usuário for maior de idade, retornar os dados do usuário.
    - Se o usuário não for maior de idade, retornar um erro. -->

<!-- 
request: {
    nome: ? ,
    emaiil: ? ,
    password: ? ,
}

response:
{
    "wagner",
    "wagner@example.com",
    "toto1234"
} -->



    

    <?php


        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $idade = $_POST['idade'];
        $password = $_POST['password'];


        if($idade >= 18){
            echo "Olá usuário, seu nome é $nome, email é $email, e você é maior de idade";
        }else{
            echo "Olá usuário, seu nome é $nome, email é $email, e você é maior de idade";
        }