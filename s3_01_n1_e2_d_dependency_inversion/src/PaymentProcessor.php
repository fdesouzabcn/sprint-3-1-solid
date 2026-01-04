<?php

declare(strict_types=1);

class PaymentProcessor
{
    private PaymentGatewayInterface $gateway;

    // Dependency Injection via constructor
    public function __construct(PaymentGatewayInterface $gateway)
    {
        $this->gateway = $gateway;
    }

    public function processPayment(float $amount): string
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Amount must be greater than zero");
        }

        return $this->gateway->processPayment($amount);
    }
}

?>