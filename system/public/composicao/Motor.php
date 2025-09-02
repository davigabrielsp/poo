<?php

class Motor
{
    public string $potencia;

    public function __construct(int $potencia)
    {
        $this->potencia = $potencia;
    }

    public function apresentarPotencia(){
        echo "Este carro tem potência de: {$this->potencia} de cavalos";
    }
}