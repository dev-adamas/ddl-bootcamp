<?php
// file includes/imports
// include, include_once, require, require_once, autoload;
// include or include_once:
include('./index.php');


$compute = new Calculation(67, 1024); # instantiating the Calculation class;

$sum = $compute->add();

$difference = $compute->subtract();

$product = $compute->multiply();

$multiple = $compute->divide();

echo "<br>";

echo("the sum: $sum; the product: $product; the difference: $difference; the multiple: $multiple");



?>