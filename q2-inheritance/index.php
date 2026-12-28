<?php
declare(strict_types=1);

// Name: AMA AWUKU-ASABRE
// Student ID: 22457084
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return $this->name . " (" . $this->getSku() .
            ") - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price -= $this->price * ($percent / 100);
    }
}


// FOOD ITEM CLASS

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Expiry: " . $this->expiryDate;
    }
}


// ELECTRONIC ITEM CLASS

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Warranty: " . $this->warrantyMonths . " months";
    }
}


// SMARTPHONE CLASS

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Storage: " . $this->storageGB . "GB";
    }
}


// TEST PROGRAM

$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-10"
);

$food2 = new FoodItem(
    "Chocolate Biscuits",
    25.00,
    "FD-002",
    "2027-06-15"
);

$electronic = new ElectronicItem(
    "Bluetooth Speaker",
    250.00,
    "EL-001",
    12
);

$phone = new SmartPhone(
    "Samsung Galaxy",
    2500.00,
    "PH-001",
    24,
    128
);

echo "PRODUCT SUMMARIES" . PHP_EOL;

echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL;

echo "FOOD EXPIRY TESTS" . PHP_EOL;

$today = "2026-12-28";

echo "Rice expired? ";
var_dump($food1->isExpired($today));

echo "Biscuits expired? ";
var_dump($food2->isExpired($today));

echo PHP_EOL;

echo "SMARTPHONE DISCOUNT" . PHP_EOL;

echo "Before discount: " . $phone->getSummary() . PHP_EOL;

$phone->applyDiscount(10);

echo "After discount: " . $phone->getSummary() . PHP_EOL;

echo PHP_EOL;

echo "INHERITANCE TESTS" . PHP_EOL;

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "SmartPhone parent class: " .
    get_parent_class($phone) . PHP_EOL;