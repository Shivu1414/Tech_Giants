<!-- 
Find the third-highest number in an array. 
-->

<?php

$employees = [
    ['name' => 'John', 'salary' => 50000],
    ['name' => 'David', 'salary' => 70000],
    ['name' => 'Alex', 'salary' => 60000],
    ['name' => 'Mike', 'salary' => 70000],
];

$salaries = array_unique(array_column($employees, "salary"));

for($i=0; $i<count($$salaries); $i++){
    for($j=$i; $j>0; $j--){
        if($salaries[$j-1] > $salaries[$j]){
            $temp = $salaries[$j-1];
            $salaries[$j-1] = $salaries[$j];
            $salaries[$j] = $temp;
        }
    }
}

echo "Third largest salaries : ".$salaries[count($salaries)-3];

?>