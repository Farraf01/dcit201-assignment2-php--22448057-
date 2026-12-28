// RICHMOND FIIFI ANSAH 22448057 Q3 POLYMORPHISM

<?php
declare(strict_types=1);



interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}