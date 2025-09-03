<?php

class ContaJuridica extends ContaBancaria
{
    private string $cnpj;

    public function __construct(string $cnpj, string $titular, string $numConta, string $agencia, float $saldo)
    {
        parent::__construct($titular, $numConta, $agencia, $saldo);
    }



    /**
     * Get the value of cnpj
     */ 
    public function getCnpj()
    {
        return $this->cnpj;
    }

    /**
     * Set the value of cnpj
     *
     * @return  self
     */ 
    public function setCnpj($cnpj)
    {
        $this->cnpj = $cnpj;

        return $this;
    }
}