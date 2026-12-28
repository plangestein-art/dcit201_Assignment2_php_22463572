<?php
declare(strict_types=1);

/*
 * Name: Antwi Baffour Stein Plange
 * Student ID: 22463572
 * Question: Q3 - Polymorphism
 */

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName,
    ) {}

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
