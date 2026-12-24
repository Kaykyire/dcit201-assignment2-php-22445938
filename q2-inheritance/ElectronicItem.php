<?php
declare(strict_types=1);

// Name: Owiredu Gabriel
// Student ID: 22445938
// Question 2: Inheritance

require_once 'Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException("Warranty cannot be negative.");
        }
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Warranty: {$this->warrantyMonths} months";
    }
}
