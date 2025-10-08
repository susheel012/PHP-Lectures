<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>More Basics of php</title>
</head>
<style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;

    }
    .container{
        margin: auto;
        max-width: 80%;
        background-color: gray;
        color: white;
        padding: 23px;
    }
</style>
<body>
    <div class="container">
        <h1>Let's learn some thing about php</h1>
        <p>Your party status: </p>
        <?php
        echo "<br>";
        echo "<br>";
        echo "If Else Statement";
        echo "<br>";
        $age = 34;
        if($age > 18){
            echo "You can go to the party";
        }else if($age == 7){
            
            echo "You are 7 years old";
        }
        else{
            echo "You can't go to the party";
        }
        echo "<br>";
        echo "<br>";
        echo "<br>";
        echo "Arrays in Php";
        echo "<br>";
        //Arrays in php
        $lang = array("Python", "C++", "Php", "Node JS");
        echo $lang[0];
        echo "<br>";
        echo count($lang);
        echo "<br>";
        
        //Loops in php
        $a = 0;
        while ($a <= 10) {
            echo "<br>";
            echo "The value of a is: ";
            echo "<br>";
            echo $a;
            $a++;
        }
        //Iterating Arrays in php using while loop
        //While
        echo "<br>";
        echo "<br>";
        echo "While Loop";
        echo "<br>";
        echo "<br>";
        $a = 0;
        while ($a < count($lang)) {
            echo "<br>";
            echo "The value of a is: ";
            echo "<br>";
            echo $lang[$a];
            $a++;
        }
        //Do while
        //1st iteration of do while loop is always run
        echo "<br>";
        echo "<br>";
        echo "Do While Loop";
        echo "<br>";
        $a = 0;
        do {
            echo "<br>";
            echo "The value of a is: ";
            echo "<br>";
            echo $a;
            $a++;
        } while ($a < 10);

        echo "<br>";
        echo "<br>";
        echo "For Loop";
        echo "<br>";
        for ($i=0; $i < count($lang) ; $i++) { 
            echo "<br>";
            echo "The value of a is: $lang[$i]";
            echo "<br>";  
        }
        // $a = 0;
        // do {
            //     echo "<br>";
            //     echo "The value of a is: ";
            //     echo "<br>";
            //     echo $lang[$a];
            //     $a++;
            // } while ($a < count($lang));
        echo "<br>";
        echo "<br>";
        echo "For Each Loop";
        echo "<br>";
        foreach($lang as $value){
            echo "The value is: ";
            echo($value);
            echo "<br>";
        }
        echo "<br>";
        echo "<br>";
        echo "Function";
        echo "<br>";
        function print4(){
            echo "F5";
            echo "<br>";
        }
        print4(); 
        print4(); 
        echo "<br>";
        function num($number){
            echo "Your number is: $number";
            echo "<br>";
        }
        num(4);
        ?>
    </div>
</body>
</html>