<?php

declare(strict_types=1);

class StripePaymentGateway implements PaymentGatewayInterface
{
    public function processPayment(float $amount): string
    {
        return "{$amount} payment processed with Stripe";
    }
}

?>