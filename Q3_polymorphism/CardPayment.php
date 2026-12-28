<?php
declare(strict_types=1);

/*
 * Name: Antwi Baffour Stein Plange
 * Student ID: 22463572
 * Question: Q3 - Polymorphism
 */

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber,
    ) {}

    public function getName(): string
    {
        $last4 = substr(preg_replace('/\D/', '', $this->cardNumber) ?? '', -4);
        return "Card ending in {$last4}";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
