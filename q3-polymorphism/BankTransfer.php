<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return $this->bankName . ' bank transfer';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
