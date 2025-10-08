<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Php Tutorial</title>
</head>
<body>
    <div class="container">
        This is my first php web
        <?php
        echo "heello from php";
        $variale1 = 34; 
        $varible3 = 45;
        echo "<br>";
        // Arithmetic operators
        echo "The value of Variable1 + Variable2 is ";
        echo "<br>";
        echo $varible3 + $variale1;
        echo "<br>";
        echo "The value of Variable1 * Variable2 is ";
        echo "<br>";
        echo $varible3 * $variale1;
        echo "<br>";
        echo "The value of Variable1 / Variable2 is ";
        echo "<br>";
        echo $varible3 / $variale1;
        echo "<br>";
        echo "The value of Variable1 - Variable2 is ";
        echo "<br>";
        echo $varible3 - $variale1;
        echo "<br>";
        
        // Assignment Operators
        $newvar = $variale1;
        // $newvar += 1;
        // $newvar *= 3;
        // $newvar -= 1;
        $newvar /= 2;
        echo "The value of new variable is";
        echo "<br>";
        echo $newvar;
        echo "<br>";
        // Comparison Operators
        // returns boolean data type
        echo "The value is 1 == 4";
        echo "<br>";
        echo var_dump(1 == 4);
        echo "<br>";
        echo "The value is 1 != 4";
        echo "<br>";
        echo var_dump(1 != 4);
        echo "<br>";
        echo "The value is 1 >= 4";
        echo "<br>";
        echo var_dump(1 >= 4);
        echo "<br>";
        echo "The value is 1 <= 4";
        echo "<br>";
        echo var_dump(1 <= 4);
        echo "<br>";
        // Increment/Decrement Operators
        echo $variale1++; 
        echo "<br>";
        echo "Value of variable1++ ";
        echo $variale1;
        echo "<br>";
        echo $variale1--; 
        echo "<br>";
        echo "Value of variable1-- ";
        echo $variale1;
        echo "<br>";
        echo ++$variale1; 
        echo "<br>";
        echo "Value of ++variable1 ";
        echo $variale1;
        echo "<br>";
        echo --$variale1; 
        echo "<br>";
        echo "Value of --variable1 ";
        echo $variale1;
        echo "<br>";
        // Logical Operator 
        // and(&&) or(||) xor (xor) not (!)
        echo "And";
        echo "<br>";
        $myVar = (true and true);
        echo var_dump($myVar);
        echo "<br>";
        $myVar = (false and true);
        echo var_dump($myVar);
        echo "<br>";
        $myVar = (true and false);
        echo var_dump($myVar);
        echo "<br>";
        $myVar = (false and false);
        echo var_dump($myVar);
        echo "<br>";
        echo "OR";
        echo "<br>";
        $myVar = (true or true);
        echo var_dump($myVar);
        echo "<br>";
        $myVar = (false or true);
        echo var_dump($myVar);
        echo "<br>";
        $myVar = (true or false);
        echo var_dump($myVar);
        echo "<br>";
        $myVar = (false or false);
        echo var_dump($myVar);
        echo "<br>";
        echo "XOR";
        echo "<br>";
        $myVar = (true xor true);
        echo var_dump($myVar);
        echo "<br>";
        $myVar = (false xor true);
        echo var_dump($myVar);
        echo "<br>";
        $myVar = (true xor false);
        echo var_dump($myVar);
        echo "<br>";
        $myVar = (false xor false);
        echo var_dump($myVar);
        echo "<br>";
        ?>

<?php
        //Data types in php 
        // 1. String
        // 2. Integer
        // 3. Float
        // 4. Boolean
        // 5. Array
        // 6. Object
        
        echo "<br>";
        $var = "This is a string";
        echo var_dump($var); //String(16)
        echo "<br>";

        $var = 67;
        echo var_dump($var); //Int(67)
        echo "<br>";

        $var = 67.1;
        echo var_dump($var); //float(67.1)
        echo "<br>";

        $var = true;
        echo var_dump($var); //Boolean
        echo "<br>";        

        //constant indetifier
        define("PI", 3.14);
        echo PI;
        ?>
    </div>
</body>
</html>