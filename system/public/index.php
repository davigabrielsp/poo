<?php

include("Pagamento.php");
include("Boleto.php");
include("CartaoCredito.php");
include("Paypal.php");


$boleto = new Boleto();
$cartaoCredito = new CartaoCredito();
$paypal = new Paypal();

processaPagamento($boleto, 2.500);
processaPagamento($cartaoCredito, 3.500);
processaPagamento($paypal, 4.500);

function processaPagamento(Pagamento $formaPagamento, $valor)
{
    $formaPagamento->pagar($valor);
}