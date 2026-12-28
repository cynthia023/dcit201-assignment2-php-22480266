<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $number;

    public function __construct(string $cardNumber)
    {
        $number = preg_replace('/[ -]/', '', $cardNumber);
        if (preg_match('/^[0-9]{4,}$/D', $number) !== 1) {
            throw new InvalidArgumentException('Card numbers contain digits only');
        }
        $this->number = $number;
    }

    public function getName(): string
    {
        return 'Card **** ' . substr($this->number, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
