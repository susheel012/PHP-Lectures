<?php
echo "Ways to connect to MySql DB";
// 1. MySQLi extension 
// 2. PDO PHP DB operation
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
$sql = 'CREATE TABLE `trip` (`sno` INT(6) NOT NULL AUTO_INCREMENT,
`name` VARCHAR(6) NOT NULL,
`dest` VARCHAR(6) NOT NULL,
PRIMARY KEY (`sno`))';
//check for the table creation
$result = mysqli_query($conn, $sql);
//check for the db createdor not
if($result){
    echo "DB was created successfully";
}
else{
    echo "DB was not created<br>" . mysqli_error($conn);
}
//Create a table with core php
echo "<br>";
echo "<br>";
?>