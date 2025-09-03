<?php 
class Carro extends Veiculo
{
    public function __construct($marca, $modelo, $ano)
    {
        parent::__construct( $marca, $modelo, $ano);
    }
    public function acelerar()
    {
        echo  "o carro da marca {$this->marca} e do modelo {$this->modelo} está acelerando<br>";
    }

    public function freiar()
    {
        echo  "o carro da marca $this->marca e do modelo $this->modelo está freiando<br>";
    }
}