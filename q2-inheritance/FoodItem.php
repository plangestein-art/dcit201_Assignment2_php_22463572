<?php
declare(strict_types=1);

/*
 * Name: Antwi Baffour Stein Plange
 * Student ID: 22463572
 * Question: Q2 - Inheritance
 */

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate,
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getFoodSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }

    // Uncomment to reproduce the fatal error for the README:
    // public function getSku(): string
    // {
    //     return $this->getSku();
    // }
}
