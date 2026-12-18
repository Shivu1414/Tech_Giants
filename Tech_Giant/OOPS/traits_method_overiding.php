<!-- 
1. Method Overiding : 
    When a child class inherit a parent class or parent traits and both (child and parent class) having same method then 
    child class method overide the parent class method.

-->


<?php

// Example 1 :
trait parentCompany1{
    function getEmployeeCounts(){
        echo "500";
    }
}

class company{
    use parentCompany1;

    function getEmployeeCounts(){
        echo "100";
    }
}

$cmp = new company();
$cmp->getEmployeeCounts();    //100



// Example 2 :
trait parentCompany1{
    function getEmployeeCounts(){
        echo "500";
    }
}

trait parentCompany2{
    function getEmployeeCounts(){
        echo "400";
    }
}

class company{
    use parentCompany1;
    use parentCompany2;

    function getEmployeeCounts(){
        echo "100";
    }
}

$cmp = new company();
$cmp->getEmployeeCounts(); //100



// Example 3 :
trait parentCompany1{
    function getEmployeeCounts(){
        echo "500";
    }
}

trait parentCompany2{
    function getEmployeeCounts(){
        echo "400";
    }
}

class company{
    use parentCompany1;
    use parentCompany2;

}

$cmp = new company();
$cmp->getEmployeeCounts(); //Error (Because in company class inherit two parent class and both have same function then it is confuse to call which one)



// Example 4 :
trait parentCompany1{
    function getEmployeeCounts(){
        echo "500";
    }
}

trait parentCompany2{
    function getEmployeeCounts(){
        echo "400";
    }
}

class company{
    use parentCompany1;
    use parentCompany2{
        parentCompany1::getEmployeeCounts insteadOf parentCompany2;
        parentCompany2::getEmployeeCounts as getEmpCounts2;
    }

}

$cmp = new company();
$cmp->getEmployeeCounts(); //500
$cmp->getEmpCounts2(); //400
?>