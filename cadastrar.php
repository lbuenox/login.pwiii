<?php
session_start();
Require 'Usuario.class.php';
Require 'conexao.php';
$usuario = new Usuario();

if(isset($_POST['nome'])){  
    $nome = $_POST['nome'];
    $email =  $_POST['email'];
    $senha =  $_POST['senha'];

    $conn = conecta();
    if( $conn){
        $user = $usuario->checkUser($email);
        if(!$user){
            $user = $usuario->inserirUsuario($nome, $email, $senha);
           if($user){
            $_SESSION['nome'] = $nome;
            header("Location:home.php");
           } else{
                echo "Erro ao cadastrar o Usuario</h1>";
           }
        }else{
            echo "Usuario JÁ CADASTRADO. Vá para o login";
            exit();
        }
    }else{
        echo "Banco indisponível, tente mais tarde";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuario</title>
</head>
<body>
    <h2>Cadastro do Usuario</h2>
    <form action="cadastrar.php" method = "post">
        <input type="text" name="nome" placeholder ="Informe o nome: " id=""><br>
        <input type="text" name="email" placeholder="Informe o email: " id=""><br>
        <input type="text" name="senha" placeholder="Informe a senha: " id=""><br>
        <input type="submit" name= "btn" value="Cadastrar">

    </form>
</body>
</html>
