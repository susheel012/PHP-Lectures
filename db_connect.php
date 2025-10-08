<?php 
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
?>