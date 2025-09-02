<?php

abstract class Conta { // não pode ser instanciada
    protected $agencia;
    protected $conta;
    protected $saldo;

    public function __construct($agencia, $conta, $saldo){
        $this->agencia = $agencia;
        $this->conta = $conta;
        $this->saldo = $saldo;
    }

    public function getDetalhes(){
        return "Agência: {$this->agencia} - conta {$this->conta} - saldo: {$this->saldo}";
    }

    public function depositar($valor){
        $this->saldo += $valor;
    }
}

class Poupanca extends Conta{
    public function saque($valor){
       if( $this->saldo >= $valor ){
            $this->saldo -= $valor;
         echo "saque {$valor} - saldo atual: {$this->saldo}";
       } else {
        echo "saldo não autorizado - saldo atual: {$this->saldo}";
       }
    }
}

class Corrente extends Conta{
    protected $limite;

    public function __construct($agencia, $conta, $saldo, $limite){
        parent::__construct($agencia, $conta, $saldo);
        $this->limite = $limite;
    }
    public function saque($valor){
       if(( $this->saldo + $this->limite) >= $valor) {
            $this->saldo -= $valor;
         echo "saque {$valor} - saldo atual: {$this->saldo}";
       } else {
        echo "saque não autorizado - saldo atual: {$this->saldo}";
       }
    }
}

$c1 = new Corrente(100, 2586, 5000, 500);
$c1->depositar(3500);
$c1->saque(8800);

echo $c1->getDetalhes();