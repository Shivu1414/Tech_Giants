<!-- 
1. Abstract Class : 
    i. Abstarct class is a template that defines methods for child class, and child class that inherit this class must have to implement that abstract method into it.
    ii. In abstract class, we declare methods but write implementation in child class.
    iii. We can not create object of abstract class.
    
Ex : 
    abstarct class car{
        abstarct function makeENgine();
    }

    class Honda extends Car{

        function makeEngine(){
            echo "engine start";
        }
    }

2. Why use abstarct class ?
    i. To define mandatory functions for child classes.
    ii. Basically abstract used to define some methods that are mandatory to implement child class if they are inherit to that.
    iii. Real life example is as like we define template for any car before making it like if car will be manufacturing than these feature must be in to as define in template.

Ex : 
    Suppose we creating an ecommerce application then we define all the feature in abstract class which we have must to be required.
-->


<?php
    abstract class productFeature{
        abstract function productDetails();
        abstract function productImage();
        abstract function productOwnerDetails();
        function common(){
            echo "common";
        }
    }

    class UploadDetails extends productFeature{
        function productDetails(){
            echo "productDetails";
        }
        function productImage(){
            echo "productImage";
        }
        function productOwnerDetails(){
            echo "productOwnerDetails";
        }
        function other(){
            echo "other";
        }
    }

    $upload = new UploadDetails();
    $upload->productDetails();
    $upload->common();

?>