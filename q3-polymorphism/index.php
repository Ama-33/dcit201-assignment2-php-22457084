<?php
declare(strict_types=1);

// Name: AMA AWUKU-ASABRE
// Student ID: 22457084
// Question 3: Polymorphism

// NETWORK ENUM

enum Network: string
{
    case MTN = "MTN";
    case Telecel = "Telecel";
    case AirtelTigo = "AirtelTigo";
}


// PAYMENT METHOD INTERFACE

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}


// MOBILE MONEY CLASS

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must contain 10 digits starting with 0."
            );
        }
    }

    public function getName(): string
    {
        return "Mobile Money (" . $this->network->value . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}


// CARD PAYMENT CLASS

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {}

    public function getName(): string
    {
        return "Card ending " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}


// CASH PAYMENT CLASS

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}


// BANK TRANSFER CLASS

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {}

    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}


// CHECKOUT FUNCTION

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return "Amount: GHS " . number_format($amount, 2) .
        " | Method: " . $method->getName() .
        " | Fee: GHS " . number_format($fee, 2) .
        " | Total: GHS " . number_format($total, 2);
}


// TEST PROGRAM

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;

$totalFees = 0.0;

echo "CHECKOUT PAYMENT TESTS" . PHP_EOL;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . PHP_EOL;

    $totalFees += $payment->getFee($amount);
}

echo PHP_EOL;

echo "Total Fees: GHS " .
    number_format($totalFees, 2) . PHP_EOL;

echo PHP_EOL;

echo "INVALID MOBILE MONEY TEST" . PHP_EOL;

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}
