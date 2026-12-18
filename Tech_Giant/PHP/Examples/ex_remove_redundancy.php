<!-- 
2. Remove redundancy characters from a string. 
-->

<?php

$str = "programming";
$arr = [];
$filter_str = "";

for($i=0; $i<strlen($str); $i++){
    if(!in_array($str[$i], $arr)) {
        $arr[] = $str[$i];
    }
}

for($i=0; $i<count($arr); $i++) {
    $filter_str = $filter_str . $arr[$i];
}
echo $filter_str;

// $result = implode($arr);
// echo $result;

?>