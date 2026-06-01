<?php
session_start();
Require 'Usuario.class.php';
Require 'conexao.php';

$conn = conecta();
if($conn){
    if(iseet([$_POST])){
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        $usuario = new Usuario();
        $user = $usuario->checkUser( $email);


        if($user){
            $user = $usuario->checkPass($email, $senha);

            $_SESSION['nome'] = $nome;
            header("Location:home.php");
        }else{
            echo "Usuário não cadastrado!";
            header("Location:cadastrar.php");

        }


    }
}else{
    echo "Banco indisponível. Tente novamente mais tarde!";
    exit();
}