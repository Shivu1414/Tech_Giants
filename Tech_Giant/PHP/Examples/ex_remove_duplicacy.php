<!-- 
2. Remove duplicate characters from a string. 
-->

<?php

$str = "programming";
$arr = [];

for($i=0; $i<strlen($str); $i++){
    if(isset($arr[$str[$i]])) {
        $arr[$str[$i]]++;
    } else {
        $arr[$str[$i]] = 1;
    }
}

foreach($arr as $key=>$val){
    if($val>1){
        unset($arr[$key]);
    }
}

$result = implode(array_keys($arr));
echo $result;

?>