<?php

include("Eletronicos.php");
include("Tv.php");


$tv = new Tv("Smart TV", 50, "Philco");
$tv->apresentar();