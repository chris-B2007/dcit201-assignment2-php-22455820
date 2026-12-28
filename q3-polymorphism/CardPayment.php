<?php
// Name: Bondam Christopher Kweku | ID: 22455820 | Question 3
declare(strict_types=1);

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
        if (!preg_match('/^\d{12,19}$/', $cardNumber)) {
            throw new InvalidArgumentException('Card number must be 12 to 19 digits');
        }
    }

    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
