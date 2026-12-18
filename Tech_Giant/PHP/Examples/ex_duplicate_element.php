<!-- 
4. Find duplicate elements in an array 
-->

<?php

$arr = [1, 2, 3, 2, 4, 5, 1, 6];
$duplicates = [];

$counts = array_count_values($arr);

foreach($counts as $key => $value){
  if($counts[$key] > 1){
    array_push($duplicates, $key);
    // $duplicates[] = $key;
  }
}

print_r($duplicates);

?>



<?php

$arr = [1, 2, 3, 2, 4, 5, 1, 6];
$duplicates = [];

for($i=0; $i<count($arr); $i++){
    $count = 0;
    for($j=0; $j<count($arr); $j++){
        if($arr[$i] == $arr[$j]){
            $count++;
        }
    }

    if($count > 1 && !in_array($arr[$i], $duplicates)){
        array_push($duplicates, $arr[$i]);
    }
}

print_r($duplicates);

?>