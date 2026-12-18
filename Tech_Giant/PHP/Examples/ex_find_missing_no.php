<!-- 
7. Find the missing number in an array 
   Array contains numbers from 1 to 5, but one number is missing.
-->

<?php

$arr = [1, 2, 4, 5];
$missing = [];

$n = 5;
for($i=1; $i<=$n; $i++) {
    if(!in_array($i, $arr)) {
        $missing[] = $i;
    }
}

print_r($missing);

?>

<?php

$arr = [1, 2, 4, 5];

$n = 5;

$total_sum = $n*($n+1) / 2;

$actual_sum = array_sum($arr);

$missing_num = $total_sum - $actual_sum;

echo $missing_num;

?>