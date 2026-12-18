<!-- 
1. Find the first non-repeating character in a string
-->


<?php

$str = "swiss";
$arr = [];
$char = '';

for($i=0; $i<strlen($str); $i++){
    if(isset($arr[$str[$i]])){
        $arr[$str[$i]]++;
    } else {
        $arr[$str[$i]] = 1;
    }
}

foreach($arr as $key => $val){
    if($val === 1){
        $char = $key;
        break;
    }
}

print_r($char);

?>