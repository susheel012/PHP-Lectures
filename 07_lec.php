<?php
echo "Ways to connect to MySql DB";
// 1. MySQLi extension 
//Connection to the db variables
$servername = 'localhost';
$username = 'root';
$pass = "";
$database = 'dbsushi';

//Create a connection object
$conn = mysqli_connect($servername, $username, $pass, $database);
echo "<br>";
if(!$conn){
    die("Sorry we failed to connect " . mysqli_connect_error());

}else{
    echo "connection was succesfull";
}
$sql = 'ALTER TABLE `trip` ADD `Date` DATE NULL AFTER `dest`';
//check for the table creation
$result = mysqli_query($conn, $sql);
//check for the db createdor not
if($result){
    echo "Column was added succesfully <br>";
}
else{
    echo "Column was not added succesfully<br>" . mysqli_error($conn);
}
//Create a table with core php
echo "<br>";
echo "<br>";
?>