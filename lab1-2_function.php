<?php
// មុខងារគណនាតម្លៃសរុប
function calculateTotal(float $price, int $quantity): float
{
    return $price * $quantity;
}

// កំណត់តម្លៃផលិតផល
$productName = "Keyboard";
$price = 25.50;
$quantity = 2;

// ហៅ Function ដើម្បីគណនា
$total = calculateTotal($price, $quantity);

// បង្ហាញលទ្ធផល

echo "Product: " . $productName . PHP_EOL;
echo "Price: $" . $price . PHP_EOL;
echo "Quantity: " . $quantity . PHP_EOL;
echo "Total: $" . $total . PHP_EOL;