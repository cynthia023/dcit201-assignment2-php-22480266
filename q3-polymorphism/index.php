<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$all = [
    new MobileMoney(Network::MTN, '0244556677'),
    new CardPayment('5105 1051 0510 5100'),
    new CashPayment(),
    new BankTransfer('Absa'),
];

echo "Paying GHS 200 each way:\n";
$feeTotal = 0.0;
foreach ($all as $number => $method) {
    echo ($number + 1) . '. ' . checkout($method, 200.0) . "\n";
    $feeTotal += $method->getFee(200.0);
}
printf("All fees together: GHS %.2F\n", $feeTotal);

echo "\nPaying GHS 80.50 by mobile money and by bank transfer:\n";
echo '- ' . checkout($all[0], 80.5) . "\n";
echo '- ' . checkout($all[3], 80.5) . "\n";

echo "\nThe Network enum has these cases:\n";
foreach (Network::cases() as $case) {
    echo '- ' . $case->name . ' (' . $case->value . ")\n";
}

echo "\nThings that must fail:\n";
foreach (['0244', '9244556677', '02445566AA'] as $wrong) {
    try {
        new MobileMoney(Network::Telecel, $wrong);
    } catch (InvalidArgumentException $e) {
        echo '- ' . $e->getMessage() . "\n";
    }
}
try {
    new CardPayment('card-number');
} catch (InvalidArgumentException $e) {
    echo '- ' . $e->getMessage() . "\n";
}
try {
    checkout(new CashPayment(), 0.0);
} catch (InvalidArgumentException $e) {
    echo '- ' . $e->getMessage() . "\n";
}
