<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

// Only the interface is used here. checkout() does not know or care which payment class it got.
// (The if below checks the amount, not the type of the payment method.)
function checkout(PaymentMethod $method, float $amount): string
{
    if ($amount <= 0) {
        throw new InvalidArgumentException('Payment amount must be greater than zero');
    }

    $fee = $method->getFee($amount);

    return sprintf(
        'GHS %.2F paid by %s, fee GHS %.2F, total GHS %.2F',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}
