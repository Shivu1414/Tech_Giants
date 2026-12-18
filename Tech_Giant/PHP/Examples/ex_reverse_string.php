<!-- 
2. Reverse a string without using strrev()
-->

<?php

$str = "Hello World";
$reverse = "";

for($i=strlen($str)-1; $i>=0; $i--){
  $reverse = $reverse.$str[$i];
}

echo $reverse;

?>