<?php

include("InterfaceBase.php");
include("Pessoa.php");

$p = new Pessoa("Jose", 35);

echo $p->apresentarPessoa();
echo '<br>'.$p->exibirNomeClass();
echo '<br>'.$p->exibirTipoPropriedade();