<?php

require_once("Carro.php");
require_once("Motor.php");

$c = new Carro("Celta", 1500);
$c2 = new Carro("Gol", 2300);


$c->exibirDetalhesCarro();
echo "<hr>";
$c2->exibirDetalhesCarro();