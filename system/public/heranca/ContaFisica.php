<?php

class ContaFisica extends ContaBancaria
{
    private string $cpf;

    public function __construct(string $cpf, string $titular, string $numConta, string $agencia, float $saldo)
    {
        parent::__construct($titular, $numConta, $agencia, $saldo);
    }

    public function getCpf()
    {
        return $this->cpf;
    }


    public function setCpf($cpf)
    {
        $this->cpf = $cpf;

        return $this;
    }
}