<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28'; // fixed so that the output is always the same

$products = [
    new FoodItem('Maggi Cubes Pack', 11.00, 'FD-510', '2027-02-28'),
    new FoodItem('Fresh Eggs Crate', 48.00, 'FD-511', '2026-12-25'),
    new ElectronicItem('Hair Dryer', 150.00, 'EL-510', 12),
    new SmartPhone('Redmi Note 13', 1900.00, 'PH-510', 18, 128),
];

echo "SUMMARIES\n";
foreach ($products as $p) {
    echo '  ' . $p->getSummary() . "\n";
}

echo "\nEXPIRY CHECK ($today)\n";
foreach ($products as $p) {
    if ($p instanceof FoodItem) {
        echo '  ' . $p->getSku() . ': ' . ($p->isExpired($today) ? 'expired' : 'not expired') . "\n";
    }
}
echo '  Eggs on 2026-12-25 itself: ' . ($products[1]->isExpired('2026-12-25') ? 'expired' : 'not expired') . "\n";

echo "\nDISCOUNTS\n";
$phone = $products[3];
echo '  ' . $phone->getSummary() . "\n";
$phone->applyDiscount(15);
echo '  15% off: ' . $phone->getSummary() . "\n";
$products[2]->applyDiscount(100);
echo '  100% off the hair dryer: GHS ' . number_format($products[2]->getPrice(), 2) . "\n";
try {
    $phone->applyDiscount(100.5);
} catch (InvalidArgumentException $e) {
    echo '  100.5% off: ' . $e->getMessage() . "\n";
}

echo "\nINHERITANCE\n";
echo '  SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo '  SmartPhone instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'yes' : 'no') . "\n";
echo '  SmartPhone instanceof FoodItem: ' . ($phone instanceof FoodItem ? 'yes' : 'no') . "\n";
echo '  get_parent_class(SmartPhone) = ' . get_parent_class($phone) . "\n";
echo '  get_parent_class(ElectronicItem) = ' . get_parent_class(ElectronicItem::class) . "\n";

echo "\nBAD INPUT\n";
try {
    new FoodItem('Broken', 1.00, 'FD-599', '28-12-2027');
} catch (InvalidArgumentException $e) {
    echo '  ' . $e->getMessage() . "\n";
}
