<?php
declare(strict_types=1);

/*
 * Name: Antwi Baffour Stein Plange
 * Student ID: 22463572
 * Question: Q2 - Inheritance
 */

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 28.00, 'FD-002', '2026-09-01');
$lamp = new ElectronicItem('Desk Lamp', 190.00, 'EL-010', 12);
$phone = new SmartPhone('Pixel 9a', 4200.00, 'SP-101', 24, 256);

echo $rice->getFoodSummary() . "\n";
echo $milk->getFoodSummary() . "\n";
echo $lamp->getElectronicSummary() . "\n";
echo $phone->getSmartPhoneSummary() . "\n";

echo "Rice expired? " . ($rice->isExpired($today) ? 'yes' : 'no') . "\n";
echo "Milk expired? " . ($milk->isExpired($today) ? 'yes' : 'no') . "\n";

$phone->applyDiscount(10.0);
echo "After 10% discount: " . $phone->getSmartPhoneSummary() . "\n";

echo "SmartPhone instanceof Product? " . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo "SmartPhone parent: " . get_parent_class($phone) . "\n";
echo "ElectronicItem parent: " . get_parent_class($lamp) . "\n";
