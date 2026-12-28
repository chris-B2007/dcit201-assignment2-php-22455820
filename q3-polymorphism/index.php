<?php
// Name: Bondam Christopher Kweku | ID: 22455820 | Question 3
declare(strict_types=1);

require_once 'checkout.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

echo "===== CHECKOUT FOR GHS 200 =====\n";
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

printf("\nTotal fees: GHS %.2f\n", $totalFees);

echo "\n===== INVALID MOBILE MONEY NUMBER =====\n";
try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . "\n";
}
