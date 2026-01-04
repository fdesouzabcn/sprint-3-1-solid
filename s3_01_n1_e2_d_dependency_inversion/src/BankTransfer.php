<?php

declare(strict_types=1);

class BankTransfer implements PaymentGatewayInterface
{
    public function processPayment(float $amount): string
    {
        return "{$amount} bank transfer done";
    }
}

?>