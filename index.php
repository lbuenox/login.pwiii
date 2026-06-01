<?php

Require 'Usuario.class.php';
Require 'conexao.php';
$usuario = new Usuario();

$conn = conecta();

if( $conn ){
    ?>
    <h1>Login</h1>
    <form method ="post" action="login.php" >
        <input type="text" placeholder = "Digite um nome" name="nome"><p>
        <input type="text" placeholder = "Digite um email" name="email"><p>
        <input type="password" placeholder = "Digite uma senha" name="senha"><p>
        <input type="submit" value="Login"><p>
        <a href = "cadastrar.php"> Novo por aqui ? Cadastre-se</a>
    </form>
    <?php
}

