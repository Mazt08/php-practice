<?php
//integers
$name = "John Doe";
$food = "pizza";
$email = "johndoe123@example.com";
//num
$age = 22;
$users = 3;
$quantity = 4;
//float
$gpa = 2.5;
$price = 4.99;
//boolean
$online = true;
$employed = false;

$total = null;

echo "{$name} ordered {$quantity}x {$food} <br>";
$total = $quantity * $price;
echo "the price will be \${$total}";
?>