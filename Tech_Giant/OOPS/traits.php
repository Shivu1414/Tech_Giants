<!-- 
1. Traits : 
    i. Multiple inheritance not possible in Php but using traits we can implement multiple inheritance.
    ii. It is a machenism so that we can perform multiple inheritance in single inheritance programming languages.
    iii. In a class multiple traits can be used.

-->

<?php

trait parentCompany1{
    function getTotalEmp(){
        echo "600 Employees";
    }
    function getProject(){
        echo "AI AGENTS";
    }
}

trait parentCompany2{
    function getTotalOffice(){
        echo "5 Offices";
    }
}

class company{
    use parentCompany1;
    use parentCompany2;
}

$cmp = new company();
$cmp->getProject();
$cmp->getTotalOffice();
$cmp->getTotalEmp();

?>