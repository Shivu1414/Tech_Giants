<!-- 
1. In PHP, strings are subsequence charecters which are surrounded by double or single quotes

2. In double quote variables are replaced by their value but in single quote variable getting output as it is.
-->


<?php
    $x = "John";
    echo "Hello $x\n";
    echo "\tHow are you?\n";
?>
<!--
Hello John
	How are you? 
 -->

<?php
    $x = 'John';
    echo 'Hello $x\n';
    echo '\tHow are you?\n';
?>
<!--
Hello $x\n\tHow are you?\n
 -->


<!-- 
3. String inbuilt functions:
    a. Length & Counting
        i. strlen()
        ii. str_word_count()
        iii. substr_count()

    b. Searching & Checking
        i. strpos()
        ii. stripos()
        iii. str_contains()
        iv. str_starts_with()
        v. str_ends_with()

    c. Slicing & Replacing
        i. substr()
        ii. str_replace()
        iii. str_ireplace()
        iv. strrev()

    d. Trimming & Padding
        i. trim()
        ii. ltrim() / rtrim()
        iii. str_pad()

    e. Splitting, Joining & Sanitizing
        i. explode($delimiter, $string)
        ii. str_split()
        iii. implode($separator, $array)
        iv. join($separator, $array)

    f. Case Formatting
        i. strtolower()
        ii. strtoupper()
        iii. ucfirst()
        iv. ucwords() 
-->

<?php
// 1. strlen()
    $str = "Hello";
    $length = strlen($str);
    echo $length;  // 6


// 2. str_word_count()
    $str = "Hello how are you!";
    $result = str_word_count($str);
    echo $result;  // 4

// 3. substr_count()
    $str = "Hello how are you!";
    $result = substr_count($str, 'e');
    $result2 = substr_count($str, 'you');
    echo $result;   // 2


// 4. strpos()
    $str = "Hello how are you!";
    $result = strpos($str, 'how');
    echo $result;   // 6
    $result = strpos($str, 'How');
    echo $result;   // It will return False but php show nothing


// 5. stripos()
    $str = "Hello how are you!";
    $result = stripos($str, 'h');
    echo $result;   // 0


// 6. str_contains()
    $str = "Hello how are you!";
    $result = str_contains($str, 'h');
    echo $result;


// 7. str_starts_with()
    $str = "Hello how are you!";

    $result = str_starts_with($str, 'Hello');
    echo $result;   // 1
    $result2 = str_starts_with($str, '');
    echo $result2;   // 1
    $result3 = str_starts_with($str, 'hello');
    echo $result3;   // 0


// 8. str_ends_with()
    $str = "Hello how are you!";

    $result = str_ends_with($str, 'you');
    echo $result;   // It will return False but php show nothing
    $result2 = str_ends_with($str, 'you!');
    echo $result2;  // 1


// 9. substr()
    $str = "Hello how are you!";
    $result = substr($str, 1, 5);
    echo $result;   // ello 


// 10. str_replace()
    $str = "Hello how are you!";
    $result = str_replace("how", "who", $str);
    echo $result;   // Hello who are you!


// 11. str_ireplace()
    $str = "Hello how are you!";
    $result = str_ireplace("How", "who", $str);
    echo $result;   // Hello who are you!


// 12. strrev()
    $str = "Hello how are you!";
    $result = strrev($str);
    echo $result;   // !uoy era woh olleH


// 13. trim()
    $str = "   Hello how are you!  ";
    $result = trim($str);
    echo $result;   // Hello how are you!


// 14. ltrim() / rtrim()       
// (It removes all the charector which lie in given string means if given param is "04.0 " so if str="14.00 " 
// so it remove all charecter that match in param string from right side like first match space in str and check param string have to remove or not
// then '0' then '.' then '4' is given to remove or not if present that char in substr then it remove that)
    $str = "   Hello how are you!  ";
    $result1 = ltrim($str);
    $result2 = ltrim($str, " He");
    echo $result1;   //Hello how are you!
    echo $result2;   //llo how are you!  

    $str = "14.00  ";
    $result1 = rtrim($str); 
    $result2 = rtrim($str, "00 ");
    $result3 = rtrim($str, "0.");
    $result4 = rtrim($str, "04.");
    echo $result1;   //14.00
    echo $result2;   //14.
    echo $result3;   //14
    echo $result4;   //1


// 15. str_pad()   (str_pad( string $string, int $length, string $pad_string = " ", int $pad_type = STR_PAD_RIGHT/STR_PAD_LEFT/STR_PAD_BOTH ): string)
    echo str_pad("42", 5, "0", STR_PAD_LEFT);   // Output: 00042
    echo "'" . str_pad("PHP", 6) . "'";        // Output: 'PHP   '  (padded with 3 spaces on the right to reach length 6)


// 16. explode($delimiter, $string)
    $str = " hello guys there! ";
    $arr = explode(" ", $str);
    print_r($arr);   // Array ( [0] =>  [1] => hello [2] => guys [3] => there! [4] => )
    $arr = explode("O", $str);
    print_r($arr);   // Array ( [0] =>  hell [1] =>  guys there! )


// 17. str_split()     (str_split(string $string, int $length = 1): array)
    $str = "PHP";
    print_r(str_split($str));  // Array ( [0] => P [1] => H [2] => P )
    print_r(str_split("12345678", 2)); // Array ( [0] => 12 [1] => 34 [2] => 56 [3] => 78 )


// 18. implode($separator, $array)
    $tags = ['php', 'mysql', 'laravel'];
    $result1 = implode($tags);
    $result2 = implode(", ",$tags); 
    echo $result1;  //phpmysqllaravel
    echo $result2;  //php, mysql, laravel

// Associative arrays (only values are joined, not keys):
$user = ['name' => 'Rohan', 'role' => 'Developer'];
echo implode(' - ', $user);  // Output: Rohan - Developer


// 19. join($separator, $array)
$skills = ['PHP', 'MySQL', 'Laravel'];
echo join(' | ', $skills);  // Output: PHP | MySQL | Laravel

//implode and join are same 
echo implode(', ', $items); // apple, banana, cherry
echo join(', ', $items);    // apple, banana, cherry


// 20. strtolower()
$str = "HEllo NEw";
$result1 = strtolower($str); 
echo $result1;  //hello new


// 21. strtoupper()
$str = "HEllo NEw";
$result1 = strtoupper($str); 
echo $result1;  //HELLO NEW


// 22. ucfirst()
$str = "hello new";
$result1 = ucfirst($str); 
echo $result1;  //Hello new


// 23. ucwords() 
$str = "hello new";
$result1 = ucwords($str); 
echo $result1;  //Hello New


?>