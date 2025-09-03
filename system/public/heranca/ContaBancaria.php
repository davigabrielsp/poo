<?php

class ContaBancaria
{
    protected string $titular;
    protected string $numConta;
    protected string $agencia;
    protected float $saldo;

    public function __construct(string $titular, string $numConta, string $agencia, float $saldo){
        $this->titular = $titular;
        $this->numConta = $numConta;
        $this->agencia = $agencia;
        $this->saldo = $saldo;
    }
    public function depositar(float $valor)
    {
        if($valor <=0):
            throw new InvalidArgumentException("Valor insuficiente");
        endif;
        $this->saldo += $valor;

        echo "Deposito de R$ {$valor} realizado com sucesso<br> novo saldo é de R$ {$this->saldo}";
    }
    public function sacar(float $valor)
    {
        if($valor <=0){
            throw new InvalidArgumentException("Valor insuficiente");
        }
        if($valor > $this->saldo):
            throw new InvalidArgumentException("Valor insuficiente");
        endif;
        echo "Saque realizado com sucesso";

        $this->saldo -= $valor;

        echo "Saque de R$ {$valor} realizado com sucesso<br> novo saldo é de R$ {$this->saldo}";
    }

    public function consultarSaldo()
    {
        echo "Saldo atual é de R$ {$this->saldo}";
    }

    public function getTitular()
    {
        return $this->titular;
    }

    public function setTitular(string $titular)
    {
        return $this->titular = $titular;
    }

        public function getNumConta()
    {
        return $this->numConta;
    }

    public function setNumConta(string $numConta)
    {
        return $this->numConta = $numConta;
    }

        public function getAgencia()
    {
        return $this->agencia;
    }

    public function setAgencia(string $agencia)
    {
        return $this->agencia = $agencia;
    }

        public function getSaldo()
    {
        return $this->saldo;
    }

    public function setSaldo(float $saldo)
    {
        return $this->saldo = $saldo;
    }

}