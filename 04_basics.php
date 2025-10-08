<?php
echo "Welcome to scope and local global vars in php";
echo "<br>";
$a = 96; //Global Variables
function val(){
    $a = 98; //Local Variables
    global $a; //Take access of global variable
    echo "The value of your variable is $a";
}
val();
echo "<br>";
echo $a;
echo "<br>";
echo "<br>";
?>