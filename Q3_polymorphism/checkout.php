<?php
declare(strict_types=1);

/*
 * Name: Antwi Baffour Stein Plange
 * Student ID: 22463572
 * Question: Q3 - Polymorphism
 */

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $total,
    );
}
