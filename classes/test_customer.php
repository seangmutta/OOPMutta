
<?php
require_once('Class_Customer.php');
$c = new Customer();
$c->id = 1;
$c->name = "Seang Mutta";
$c->phone = "012345678";
echo "Customer ID: " . $c->id . "<br>";
echo "Customer Name: " . $c->name . "<br>";
echo "Customer Phone: " . $c->phone . "<br>";
?>
