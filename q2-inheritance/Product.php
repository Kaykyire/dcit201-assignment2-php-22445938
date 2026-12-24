<?php
declare(strict_types=1);

// Name: Owiredu Gabriel
// Student ID: 22445938
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        if ($name === '' || $price < 0 || $sku === '') {
            throw new InvalidArgumentException("Invalid product details.");
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be between 0 and 100.");
        }

        $this->price -= $this->price * ($percent / 100);
    }

    public function getSummary(): string
    {
        return "Product: {$this->name} | Price: GHS " .
            number_format($this->price, 2) . " | SKU: {$this->getSku()}";
    }
}
