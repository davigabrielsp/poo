<?php

class Pessoa implements InterfaceBase
{
    public string $nome;
    public int $idade;

    public function __construct(string $nome, int $idade)
    {
        $this->nome = $nome;
        $this->idade = $idade; 
    }

    public function apresentarPessoa()
    {
        return "Olá, me chamo {$this->nome} e tenho {$this->idade} anos de idade";
    }

    public function exibirNomeClass(){
        return "Olá, sou a classe " . __CLASS__."<br>";
    }

    public function exibirPropriedade(){
        $propriedade = get_object_vars($this);
        foreach($propriedade as $key => $value)
        {
            echo "Propriedade: " . $key . "<br>";
        }
        
    }

    public function exibirTipoPropriedade(){
        $propriedade = get_object_vars($this);

        foreach ($propriedade as $key => $value) {
           echo "A propriedade $key é do tipo " . gettype($value);
        }

    }
}