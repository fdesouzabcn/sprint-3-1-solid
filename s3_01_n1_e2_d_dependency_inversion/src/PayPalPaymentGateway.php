<?php

declare(strict_types=1);

class PayPalPaymentGateway implements PaymentGatewayInterface
{
    public function processPayment(float $amount): string
    {
        return "{$amount} payment processed by PayPal";
    }
}

?>