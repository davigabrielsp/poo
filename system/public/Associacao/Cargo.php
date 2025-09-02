<?php

class Cargo
{
    public string $funcao;

    public function __construct(string $funcao){
        $this->funcao = $funcao;
    }
}