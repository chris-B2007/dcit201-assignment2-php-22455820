<?php
// Name: Bondam Christopher Kweku | ID: 22455820 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
