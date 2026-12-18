<!-- 
4. Swap two numbers without using a third variable. 
-->

<?php

$num1 = 5;
$num2 = 10;

$num1 = $num1 + $num2;
$num2 = $num1 - $num2;
$num1 = $num1 - $num2;

echo "Number 1  : ".$num1;
echo "\n";
echo "Number 2  : ".$num2;

?>