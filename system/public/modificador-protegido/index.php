<?php
require_once("Funcionario.php");
require_once("Gerente.php");
require_once("Operario.php");

$g = new Gerente("Jose", 2.500, "Analista Financeiro");

echo $g->apresentarFuncionario();

echo "<hr>" . $g->gerarBonus();

$f = new Funcionario("Ademir", 3200);
echo "<hr>";

$o = new Operario("Luiz", 5.000, "Contabil");

$o->apresentarFuncionario();
