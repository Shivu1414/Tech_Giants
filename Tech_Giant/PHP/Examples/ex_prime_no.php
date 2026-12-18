<!-- 
9. Check whether a number is prime 
-->

<?php

$num = 7;
$isPrime = true;

if($num <= 1){
    $isPrime = false; 
} else {
    for($i=2; $i<=sqrt($num); $i++){
        if($num%$i === 0){
            $isPrime = false;
            break;
        }
    }
}


echo $isPrime ? "Prime Number" : "Not Prime Number";

?>