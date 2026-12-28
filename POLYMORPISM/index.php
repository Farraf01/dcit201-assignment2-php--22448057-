<?php
declare(strict_types=1);

// Name: YOUR FULL NAME
// Student ID: YOUR STUDENT ID
// Question: 3 - Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

// Checkout function
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . "\n"
        . "Amount: GHS " . number_format($amount, 2) . "\n"
        . "Fee: GHS " . number_format($fee, 2) . "\n"
        . "Total: GHS " . number_format($total, 2) . "\n";
}

echo "===== CAMPUS CHECKOUT SYSTEM =====\n\n";

// Create payment objects
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB")
];

// Set payment amount
$amount = 200.00;

$totalFees = 0.0;

// Process each payment method
foreach ($payments as $payment) {

    echo checkout($payment, $amount);

    $totalFees += $payment->getFee($amount);

    echo "-----------------------------\n";
}

// Display total fees
echo "\n===== TOTAL PAYMENT FEES =====\n";

echo "Total fees: GHS " . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\n===== TESTING INVALID PHONE NUMBER =====\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");

    echo "Mobile money account created successfully.\n";

} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage() . "\n";
}