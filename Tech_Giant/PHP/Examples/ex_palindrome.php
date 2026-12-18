<!-- 
3. Check whether a string is a palindrome 
-->

<?php

$str = "madam";

$reverse = "";

for($i=strlen($str)-1; $i>=0; $i--){
    $reverse .= $str[$i];
}

if($str === $reverse){
    echo "String is palindrome";
} else {
    echo "String is not palindrome";
}

?>