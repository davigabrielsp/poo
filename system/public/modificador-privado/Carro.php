<?php

class Carro
{
    private string $modelo;
    private string $marca;
    private string $ano;
    public function __construct(string $modelo, string $marca, string $ano)
    {
        $this->modelo = $modelo;
        $this->marca = $marca;
        $this->ano = $ano;
    }

    public function getMarca(){
        return $this->marca;
    }
    public function setMarca($marca){
        return $this->marca = $marca;
    }

    public function getModelo(){
        return $this->modelo;
    }
    public function setModelo($modelo){
        return $this->modelo = $modelo;
    }
    public function getAno(){
        return $this->ano;
    }
    public function setAno($ano){
        return $this->ano = $ano;
    }

    public function ExibirDetalheCarro()
    {
        echo "O Carro {$this->modelo} é da marca {$this->marca} do ano {$this->ano}";
    }
}