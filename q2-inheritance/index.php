<?php
//Daniel Hans-Jorie-22474989
declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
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
        return sprintf('%s (%s) - GHS %s', $this->name, $this->sku, number_format($this->price, 2));
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100 percent.');
        }

        $this->price *= 1 - ($percent / 100);
    }
}

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);
        if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must be a valid date in Y-m-d format.');
        }
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires: ' . $this->expiryDate;
    }
}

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
        return parent::getSummary() . ' | Warranty: ' . $this->warrantyMonths . ' months';
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Storage: ' . $this->storageGb . ' GB';
    }
}

$expiredFood = new FoodItem('Yoghurt', 12.50, 'FD-010', '2024-05-01');
$freshFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2099-12-31');
$electronics = new ElectronicItem('Bluetooth Speaker', 250.00, 'EL-001', 12);
$phone = new SmartPhone('Campus X', 2400.00, 'PH-001', 24, 256);

foreach ([$expiredFood, $freshFood, $electronics, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

echo 'Yoghurt expired: ' . ($expiredFood->isExpired('2026-12-24') ? 'yes' : 'no') . PHP_EOL;
echo 'Rice expired: ' . ($freshFood->isExpired('2026-12-24') ? 'yes' : 'no') . PHP_EOL;

$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'SmartPhone parent class: ' . get_parent_class($phone) . PHP_EOL;
