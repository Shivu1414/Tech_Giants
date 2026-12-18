<!-- 
1. Find the second-highest salary

$employees = [
    ['name' => 'John', 'salary' => 50000],
    ['name' => 'David', 'salary' => 70000],
    ['name' => 'Alex', 'salary' => 60000],
    ['name' => 'Mike', 'salary' => 70000],
];
-->

<?php

$employees = [
    ['name' => 'John', 'salary' => 50000],
    ['name' => 'David', 'salary' => 70000],
    ['name' => 'Alex', 'salary' => 60000],
    ['name' => 'Mike', 'salary' => 70000],
];

$salaries = array_unique(array_column($employees, "salary"));
rsort($salaries);
$second_largest = $salaries[1];

echo "Second largest salary : ".$second_largest. "\n";

foreach($employees as $employee){
  if($employee['salary'] == $second_largest){
    $name = $employee['name'];
  }
}

echo "Employee : ".$name;

?>

