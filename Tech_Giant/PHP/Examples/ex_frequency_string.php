<!-- 
6. Count the frequency of each character in a string

Output:
p => 1
r => 2
o => 1
g => 2
a => 1
m => 2
i => 1
n => 1
-->

<?php

$str = "programming";
$frequency = [];

for($j=0; $j<strlen($str); $j++){

    if(isset($frequency[$str[$j]])) {
        $frequency[$str[$j]]++;
    } else {
        $frequency[$str[$j]] = 1;
    }
}

print_r($frequency);

?>