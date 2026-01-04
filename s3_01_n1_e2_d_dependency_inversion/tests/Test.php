<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/PaymentGatewayInterface.php';
require_once __DIR__ . '/../src/StripePaymentGateway.php';
require_once __DIR__ . '/../src/PayPalPaymentGateway.php';
require_once __DIR__ . '/../src/BankTransfer.php';
require_once __DIR__ . '/../src/PaymentProcessor.php';

// Using Stripe
$stripeGateway = new StripePaymentGateway();
$processor = new PaymentProcessor($stripeGateway);
echo $processor->processPayment(100.50) . "\n";

// Using PayPal - just change the gateway!
$paypalGateway = new PayPalPaymentGateway();
$processor = new PaymentProcessor($paypalGateway);
echo $processor->processPayment(75.00) . "\n";

// Using Bank Transfer
$bankTransfer = new BankTransfer();
$processor = new PaymentProcessor($bankTransfer);
echo $processor->processPayment(200.00) . "\n";

// Validanting that ZERO throws error
//$bankTransfer = new BankTransfer();
// $processor = new PaymentProcessor($bankTransfer);