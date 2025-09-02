<?php

class Pessoa {
    public string $nome;
    public int $idade;

    public function __construct(string $nome, int $idade){
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function correr(){
        return  $this->nome . ' - ' . $this->idade;
    } 
}

$p1 = new Pessoa("admin", 25);


echo $p1->correr();