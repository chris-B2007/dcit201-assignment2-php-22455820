<?php
// Name: Bondam Christopher Kweku | ID: 22455820 | Question 3
declare(strict_types=1);

require_once 'PaymentMethod.php';
require_once 'Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException('Phone must be 10 digits starting with 0');
        }
    }

    public function getName(): string
    {
        return 'Mobile Money (' . $this->network->value . ' ' . $this->phone . ')';
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
