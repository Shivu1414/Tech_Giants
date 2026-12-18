<!-- 
8. Find the largest and smallest number in an array 
-->

<?php

$arr = [10, 45, 2, 89, 34, 1];

sort($arr);

echo "Largest : " . $arr[count($arr) - 1];
echo "\n";
echo "Smallest : " . $arr[0];

?>


<?php

$arr = [10, 45, 2, 89, 34, 1];
$smallest = $arr[0];
$largest = $arr[0];

for($i=0; $i<count($arr); $i++) {
    if($arr[$i] > $largest) {
        $largest = $arr[$i];
    } elseif($arr[$i] < $largest) {
        $smallest = $arr[$i];
    }
}

echo "Largest : " . $largest;
echo "\n";
echo "Smallest : " . $smallest;

?>