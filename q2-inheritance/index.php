<?php
// Name: Bondam Christopher Kweku | ID: 22455820 | Question 2
declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 15.50, 'FD-002', '2026-12-01');
$charger = new ElectronicItem('USB-C Charger', 85.00, 'EL-001', 12);
$phone = new SmartPhone('Tecno Spark 20', 1800.00, 'EL-002', 12, 128);

echo "===== SUMMARIES =====\n";
foreach ([$rice, $milk, $charger, $phone] as $p) {
    echo $p->getSummary() . "\n";
}

echo "\n===== EXPIRY CHECK (today is $today) =====\n";
echo $rice->getSummary() . ' -> expired? ' . var_export($rice->isExpired($today), true) . "\n";
echo $milk->getSummary() . ' -> expired? ' . var_export($milk->isExpired($today), true) . "\n";

echo "\n===== DISCOUNT =====\n";
echo 'Before: ' . $phone->getSummary() . "\n";
$phone->applyDiscount(10);
echo 'After 10% off: ' . $phone->getSummary() . "\n";

echo "\n===== INHERITANCE CHECKS =====\n";
echo 'SmartPhone instanceof Product: ' . var_export($phone instanceof Product, true) . "\n";
echo 'SmartPhone instanceof ElectronicItem: ' . var_export($phone instanceof ElectronicItem, true) . "\n";
echo 'get_parent_class(SmartPhone): ' . get_parent_class($phone) . "\n";
echo 'get_parent_class(ElectronicItem): ' . get_parent_class('ElectronicItem') . "\n";

echo "\n===== INVALID DATA =====\n";
try {
    new FoodItem('Bad Date Item', 5.00, 'FD-003', '30/06/2027');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . "\n";
}
