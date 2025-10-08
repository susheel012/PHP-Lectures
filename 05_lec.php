<?php
echo "Ways to connect to MySql DB";
// 1. MySQLi extension 
// 2. PDO PHP DB operation
//Connection to the db variables
$servername = 'localhost';
$username = 'root';
$pass = "";

//Create a connection object
$conn = mysqli_connect($servername, $username, $pass);
echo "<br>";
if(!$conn){
    die("Sorry we failed to connect " . mysqli_connect_error());

}else{
    echo "connection was succesfull";
}
echo "<br>";
//Create database using PHP core
$sql = "CREATE DATABASE dbsushi";
$result = mysqli_query($conn, $sql);
//check for the db createdor not
if($result){
    echo "DB was created successfully";
}
else{
    echo "DB was not created<br>" . mysqli_error($conn);
}
echo "<br>";
?>