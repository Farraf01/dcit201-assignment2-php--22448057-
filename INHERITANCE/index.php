// RICHMOND FIIFI ANSAH 22448057 Q2 INHERITANCE

<?php
declare(strict_types=1);



require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-01-15");

$food2 = new FoodItem("Milk Powder", 85.00, "FD-002", "2027-06-30");

$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

$phone = new SmartPhone("Samsung Galaxy", 3500.00, "SP-001", 12, 256);

echo "===== PRODUCT SUMMARIES =====\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\n===== FOOD EXPIRY CHECK =====\n";

$today = "2026-12-28";

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired($today));

echo "Milk Powder expired: ";
var_dump($food2->isExpired($today));

echo "\n===== SMARTPHONE DISCOUNT =====\n";

$phone->applyDiscount(10);

echo "Phone after 10% discount:\n";
echo $phone->getSummary() . "\n";

echo "\n===== INHERITANCE TEST =====\n";

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "Direct parent class of SmartPhone: ";
echo get_parent_class($phone) . "\n";

echo "Parent class of ElectronicItem: ";
echo get_parent_class(ElectronicItem::class) . "\n";