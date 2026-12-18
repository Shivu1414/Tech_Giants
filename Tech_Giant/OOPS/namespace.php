<!-- 
1. Namespace :
    i. In one namespace we can create multiples of classes (like multiple functions in a class) so that they can better perform.
    ii. To organize in better way to the classes in large project we are using namespace.
    iii. They allow the same name to be used for more than one classes because in a project we can't use same name of two different 
        classes without namespace.
    iv. Namespace allow for better organizing by grouping classes that work togetter to perform a task.
    v. Namespace always define at top of the file.
-->


<!--  Example 1 : Without Namespace  -->
<!--  teacher.php file:  -->
<?php
    class JoiningDetails{
        function joiningDate(){
            echo "1 November";
        }
    }
?>


<!--  student.php file: -->
<?php
    class JoiningDetails{
        function admissionDate(){
            echo "15 November";
        }
    }
?>


<!--  management.php file: -->
<?php
include('./teacher.php');
include('./student.php');

$teacher = new JoiningDetails();
$teacher->joiningDate();           //Throw fatal error, can't declare same class again because already n teacher.php
?>





<!--  Example 2 : With Namespace  -->
<!--  teacher.php file:  -->
<?php
    namespace teacher;

    class JoiningDetails{
        function joiningDate(){
            echo "1 November";
        }
    }
?>


<!--  student.php file: -->
<?php
    namespace student;

    class JoiningDetails{
        function admissionDate(){
            echo "15 November";
        }
    }
?>


<!--  management.php file: -->
<?php
include('./teacher.php');
include('./student.php');

$teacher = new teacher\JoiningDetails();
$teacher->joiningDate();           //1 November

echo "<br/>";

$std = new student\JoiningDetails();
$std->admissionDate();           //15 November
?>