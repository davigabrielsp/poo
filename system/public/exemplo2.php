<?php

class Fabricante{
    private $nome;

    public function __construct($nome){
        $this->nome = $nome;
    }

    public function getNome(){
        return $this->nome;
    }
}

class Produto {

    private $descricao; // apenas dentro da classe
    private $preco; // dentro das classes e derivadas

    private $fabricante;
    public function __construct($descricao, $preco,  Fabricante $fabricante){
    $this->descricao = $descricao;
    $this->preco = $preco;
    $this->fabricante = $fabricante;
    }

    public function getDetalhes(){
        return "produto: {$this->descricao} - Valor: {$this->preco} - {$this->fabricante->getNome()}";
    }

}

$f1 = new Fabricante("Editora B");
$p1 = new Produto("Camiseta", 50, $f1);

 echo $p1->getDetalhes();
//  var_dump( $p1);
