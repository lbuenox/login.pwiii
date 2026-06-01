<?php

Class Usuario{
    private $id;
    private $nome;
    private $email;
    private $senha;
    private $pdo;


    public function inserirUsuario($nome, $email, $senha){
        $sql = 'INSERT INTO usuario SET nome = :n, email = :e, senha = :s';

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(":e", $email);
        $stmt->bindValue(":n", $nome);
        $stmt->bindValue(":s", $senha);

        return $stmt-> execute();
    }

    public function checkUser($email){
        $sql  = "SELECT * FROM usuario WHERE email = :e";
        $stmt = $this->pdo->prepare($sql);
        $stmt-> bindValue(":e", $email);
        $stmt->execute();

        return $stmt-> rowCount() > 0;

    }

    public function checkPass($email, $senha){
        $sql = "SELECT * FROM usuario WHERE email = :e,  senha = :s";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":e", $email);
        $stmt->bindValue(":s", $senha);
        $stmt->execute();
        return $stmt-> rowCount() > 0;
    }

}