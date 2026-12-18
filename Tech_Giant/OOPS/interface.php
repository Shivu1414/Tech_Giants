<!-- 
1. Interface : 
    a. Interface tell what methods a class should implement.
    b. Interface class included in child class using implement keyword.

Ex.
    interface Car {
        public function engine();
    }

    class Honda implements Car{

        function engine(){
            echo "engine function";
        }
        
    }

2. Difference between Interface and abstract class

    i. Interface can not have properties, while abstract classes can have properties (variables).
    ii. All Interface methods must be in public, while abstract class methods are public or protected.
    iii. All methods are in interface are abstract, so they cannot be implemented any fucntion in same class code and the abstract keyword is not necessory to define abstract class in interface. 
-->

<?php

interface ProductFeature{
    function images();
    function ownerDetails();
}

class Products implements ProductFeature{

    function images(){
        echo "Product Images";
    }
    function ownerDetails(){
        echo "Product owner details";
    }
}

$product  = new Products();
$products->images();

?>