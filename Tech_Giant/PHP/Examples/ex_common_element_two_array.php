<!-- 
10. Find common elements between two arrays 
-->

<?php

$arr1 = [1, 2, 3, 4, 5];
$arr2 = [3, 4, 5, 6, 7];

$common = [];

foreach($arr1 as $val) {
    if(in_array($val, $arr2)){
        array_push($common, $val);
    }
}

print_r($common);

?>