<?php
declare(strict_types=1);

// Name: Owiredu Gabriel
// Student ID: 22445938
// Question 2: Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "CAMPUS SHOP PRODUCT SYSTEM\n\n";

$food1 = new FoodItem("Bread", 15.00, "FD001", "2026-12-20");
$food2 = new FoodItem("Milk", 20.00, "FD002", "2027-01-15");

$electronic = new ElectronicItem("Headphones", 150.00, "EL001", 12);

$phone = new SmartPhone("Samsung Galaxy", 2500.00, "SP001", 24, 256);

echo "PRODUCT SUMMARIES\n";
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\nEXPIRY TESTS\n";
echo "Bread expired: " . ($food1->isExpired("2026-12-24") ? "Yes" : "No") . "\n";
echo "Milk expired: " . ($food2->isExpired("2026-12-24") ? "Yes" : "No") . "\n";

echo "\nSMARTPHONE DISCOUNT\n";
echo "Original price: GHS " . number_format($phone->getPrice(), 2) . "\n";
$phone->applyDiscount(10);
echo "After 10% discount: GHS " . number_format($phone->getPrice(), 2) . "\n";

echo "\nINHERITANCE TESTS\n";
echo "SmartPhone is a Product: " .
    ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";

echo "\nSKU ACCESS\n";
echo "Phone SKU: " . $phone->getSku() . "\n";
