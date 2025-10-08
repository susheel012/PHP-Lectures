<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $str = "This is a string";
    echo $str;
    echo '<br>';
    $lenn = strlen($str);
    // string concat 
    echo "The Length of string is: " . $lenn . " Thank you ";
    echo '<br>';
    echo "The number of words in this string is: " . str_word_count($str) . " Thank you ";
    echo '<br>';
    echo "The reverse string is: " . strrev($str) . " Thank you ";
    echo '<br>';
    echo "The search for is in this string is: " . strpos($str, "is") . " Thank you ";
    echo '<br>';
    echo "The replaced string is: " . str_replace("is", "at", $str) . " Thank you ";
    // echo $lenn; 
    echo "<br>";
    date_default_timezone_set('Asia/Karachi');
    $l = date('l');
    $d = date('d S');
    $f = date('F');
    $y = date('Y');
    $time = date('h:i:s A');
    echo "Day: $l";
    echo "<br>";
    echo "Date: $d";
    echo "<br>";
    echo "Month: $f";
    echo "<br>";
    echo "Month: $y";
    echo "<br>";
    echo "Time: $time";
    
    echo "<br>";
    //Associative array
    echo "<br>";
    //Key value pair
    echo "<br>";
    echo "Associative array";
    $favCol = array(
        'shubham' => 'red',
        'Harry' => 'green',
        'susheel' => 'blue',
        8 => 'Yellow',
    );
    //How to access these values
    // echo $favCol['susheel'];
    // echo "<br>";
    // echo $favCol[8];
    echo "<br>";
    //Access through loops
    echo "<br>";
    echo "For Each Loop";
    echo "<br>";
    foreach($favCol as $key => $value){
        echo "Favorite color of $key is $value";
        echo "<br>";
    }
    echo "<br>";
    echo "<br>";
    echo "For Loop";
    echo "<br>";
    $keys = array_keys($favCol);
    $values = array_values($favCol);
    for ($i = 0; $i < count($favCol); $i++) {
        echo "Favorite color of " . $keys[$i] . " is " . $values[$i];
        echo "<br>";
    }
    echo "<br>";
    echo "While Loop";
    echo "<br>";
    $keys = array_keys($favCol);
    $values = array_values($favCol);
    $i = 0;
    while ($i < count($favCol)) {
        echo "Favorite color of " . $keys[$i] . " is " . $values[$i];
        echo "<br>";
        $i++;
    }
    echo "<br>";
    echo "Do While Loop";
    echo "<br>";
    $keys = array_keys($favCol);
    $values = array_values($favCol);
    $i = 0;
    do {
        echo "Favorite color of " . $keys[$i] . " is " . $values[$i];
        echo "<br>";
        $i++;
    } while ($i < count($favCol));
    echo "<br>";
    echo "2D Multi dimensional arrays";
    echo "<br>";
    $multiDim = array(
        array(2,5,7,8),
        array(1,2,3,1),
        array(4,5,0,1),
    );
    for($i = 0; $i < count($multiDim); $i++){
        echo var_dump($multiDim[$i]);
        echo " ";
    }
    echo "<br>";
    echo "<br>";
    echo "Nested Loops";
    echo "<br>";
    for($i = 0; $i < count($multiDim); $i++){
        for($j = 0; $j < count($multiDim[$i]); $j++){
            echo $multiDim[$i][$j];
            echo " ";
        }
        echo "<br>";
    }
    echo "<br>";
    echo "3D Multi dimensional arrays";
    echo "<br>";
    $multiDim = array(
        array(
            array(2,5,7,8),
            array(1,2,3,1),
            array(4,5,0,1),
            )
        );
    echo "<br>";
    echo $multiDim[0][0][1];
    echo "<br>";
    for($i = 0; $i < count($multiDim); $i++){
        echo var_dump($multiDim[$i]);
        echo " ";
    }
    echo "<br>";
    echo "<br>";
    echo "Nested Loops";
    echo "<br>";
    for($i = 0; $i < count($multiDim); $i++){
        for($j = 0; $j < count($multiDim[$i]); $j++){
            for($k = 0; $k < count($multiDim[$i][$j]); $k++){
                echo $multiDim[$i][$j][$k];
                echo " ";
            }
            echo "<br>";
        }
    }
    ?>
</body>

</html>