<?php

class Tv extends Eletronicos{
    private string $modelo;
    private int $polegadas;

    public function __construct(string $modelo, int $polegadas,string $marca)
    {
        $this->modelo = $modelo;
        $this->polegadas = $polegadas;
        parent::__construct($marca);
    }

    public function getModelo(){
        return $this->modelo;
    }
    public function getPolegadas(){
        return $this->polegadas;
    }

    public function setModelo(string $modelo)
    {
        return $this->modelo = $modelo;
    }

    public function setPologadas(int $polegadas)
    {
        return $this->polegadas = $polegadas;
    }

    public function apresentar()
    {
        echo "A Tv da marca {$this->marca} e do modelo {$this->modelo} e tem {$this->polegadas} polegadas";
    }
}