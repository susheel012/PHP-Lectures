<?php
echo "Ways to connect to MySQL DB using PDO<br>";

$servername = 'localhost';
$username = 'root';
$password = '';

try {
    // Create connection
    $conn = new PDO("mysql:host=$servername", $username, $password);

    echo "Connection was successful<br>";

    // Create database
    $sql = "CREATE DATABASE dbpdo";
    $conn->exec($sql);

    echo "DB was created successfully";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
