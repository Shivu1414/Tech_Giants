<!-- 
5. Find the factorial of a number 
-->

<?php

$num = 5;
$factorial = 1;

for($i=1; $i<=$num; $i++) {
    $factorial = $factorial*$i;
}

echo $factorial;

?>

<?php

function factorial($item) {

    if($item === 1){
        return 1;
    }
    $result = $item*factorial($item-1); 
    return $result;
}

echo factorial(5);

?>