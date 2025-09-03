<?php

include("Veiculo.php");
include("Carro.php");
include("Moto.php");


$c = new Carro("Fiat", "Corsa", 1998);
$m = new Moto("Yahama", "CB300", 2012);


echo $c->acelerar();
echo $c->freiar();
echo "<hr>";

// echo $m->acelerar();
// echo $m->freiar();