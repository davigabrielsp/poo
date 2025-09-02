<?php

class Departamento
{
    public string $nomeDepartamento;
    public array $funcionarios = [];

    public function __construct(string $nomeDepartamento)
    {
        $this->nomeDepartamento = $nomeDepartamento;
    }

    public function inserirFuncionarios(Funcionario $funcionario)
    {
        $this->funcionarios[] = $funcionario;
    }

    public function listarFuncionario()
    {
        echo "funcionario do departamento: " . $this->nomeDepartamento . "<br>"; 
        foreach($this->funcionarios as $funcionario){
                echo "Nome: {$funcionario->nome} <br>";
                echo "Função: {$funcionario->funcao}<hr>";
        }
    }
}