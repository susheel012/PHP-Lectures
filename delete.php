<?php
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    echo $id;
    $servername = 'localhost';
    $username = 'root';
    $pass = "";
    $database = 'dbsushi';

    //Create a connection object
    $conn = mysqli_connect($servername, $username, $pass, $database);
    $sql = "DELETE FROM `trip` WHERE `SNo.` = $id";
    $result = mysqli_query($conn, $sql);
    // Redirect back to main page
    header("Location: 09_lec.php");
    exit;
}
