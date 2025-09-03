<?php

class CartaoCredito implements Pagamento
{
    public function pagar(float $valor)
    {
        echo "Pagamento no valor de R$ ". number_format($valor, 3, ',', '.') . "gerado via cartão de crédito<hr>";
    }
}