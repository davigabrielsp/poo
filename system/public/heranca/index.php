<?php

include("ContaBancaria.php");
include("ContaJuridica.php");
include("ContaFisica.php");


$cf = new ContaFisica("000.000.000-00", "jose silva", "0001", "0025", 55.900);
//echo $cf->consultarSaldo();

echo $cf->sacar(50.00);

$cj = new ContaJuridica("000.000.000.000-00", "joao silva", "0001", "0025", 55.900);
//echo $cf->consultarSaldo();
