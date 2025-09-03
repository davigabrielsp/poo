<?php

class Paypal implements Pagamento
{
    public function pagar(float $valor)
    {
        echo "Pagamento no valor de". number_format($valor, 3, '.', ',') . "gerado paypal<hr>";
    }
}