<?php

require_once("Cliente.php");
require_once("Pedido.php");
require_once("Cargo.php");

$c1 = new Cliente("Admin", "admin@gmail.com");
$c2 = new Cliente("Admin2", "admin2@gmail.com");

$f = new Cargo("Programador");

$p = new Pedido(54545, 780.90, $c1, $f);

echo $p->apresentarPedido();