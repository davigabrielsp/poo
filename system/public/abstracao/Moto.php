<?php 
class Moto extends Veiculo
{
 public function acelerar()
    {
        echo  "a moto da marca $this->marca e do modelo $this->modelo está acelerando<br>";
    }

    public function freiar()
    {
        echo  "a moto da marca $this->marca e do modelo $this->modelo está freiando<br>";
    }
}