<?php
declare(strict_types=1);

/*
 * Name: Antwi Baffour Stein Plange
 * Student ID: 22463572
 * Question: Q3 - Polymorphism
 */

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
