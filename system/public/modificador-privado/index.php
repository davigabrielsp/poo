<?php

require_once("Carro.php");

$c = new Carro("Fiat", "Fiat uno", "2001");

$c->setMarca("Civic");
$c->setModelo("Honda");
$c->setAno("2005");


echo $c->getMarca(). "<br>";
echo $c->getModelo(). "<br>";
echo $c->getAno(). "<br>";


echo $c->ExibirDetalheCarro(); 