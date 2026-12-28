<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 2
declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku,
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2F', $this->name, $this->sku, $this->price);
    }

    final public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('A discount must be between 0 and 100');
        }
        $this->price = round($this->price * (100 - $percent) / 100, 2);
    }
}
