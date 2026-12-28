// RICHMOND FIIFI ANSAH 22448057 Q3 POLYMORPHISM

<?php
declare(strict_types=1);


require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}