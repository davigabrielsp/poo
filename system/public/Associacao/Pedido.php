<?php

class Pedido
{
    public int $numeroPedido;
    public float $valor;
    public Cliente $cliente;

    public Cargo $cargo;

    public function __construct(int $numeroPedido, float $valor, Cliente $cliente, Cargo $cargo)
    {
        $this->numeroPedido = $numeroPedido;
        $this->valor = $valor;
        $this->cliente = $cliente;
        $this->cargo = $cargo;
    }

    public function apresentarPedido(){
        echo "numero pedido:".$this->numeroPedido;
        echo "<br>valor:" . $this->valor;
        echo "<br>cliente:".$this->cliente->nome;
        echo "<br>email:".$this->cliente->email;
        echo "<br>Cargo:" . $this->cargo->funcao;

    }
}