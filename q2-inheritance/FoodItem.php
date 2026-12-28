<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 2
declare(strict_types=1);

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $this->checked($expiryDate);
    }

    private function checked(string $date): string
    {
        $d = DateTime::createFromFormat('!Y-m-d', $date);
        if ($d === false || $d->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException("Not a valid Y-m-d date: $date");
        }

        return $date;
    }

    public function isExpired(string $today): bool
    {
        $today = $this->checked($today);

        return strcmp($this->expiryDate, $today) < 0;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Expires: ' . $this->expiryDate;
    }
}
