<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
