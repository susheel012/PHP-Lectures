<?php
//Where claus
$servername = 'localhost';
$username = 'root';
$pass = "";
$database = 'dbsushi';

$conn = mysqli_connect($servername, $username, $pass, $database);

if (!$conn) {
    die('Sorry we failed to connect: ' . mysqli_connect_error());
} else {
    echo "Connection was successful";
}
echo "<br>";
echo "<br>";
//Usage of where clause to fetch data from the db
$sql2 = "SELECT * FROM trip where `from` = 'Karachi'";
$result2 = mysqli_query($conn, $sql2);
$num = mysqli_num_rows($result2);
echo "Total rows in db: " . $num;
$no = 1;
if($num > 0){
    while ($row = mysqli_fetch_assoc($result2)) {
        echo "<br>";
        echo $no . ". " . $row['name'] . " is traveling " . " From " . $row['from'] . " To " . $row['to'] . " On " . $row['Date'];
        echo "<br>";
        $no += 1;
    }
}
//Usage of where clause to update data
$sql_update = "UPDATE `trip` SET `name` = 'Sushi' WHERE `trip` . `SNo.` = 51" ;
$aff = mysqli_affected_rows($conn); //check how many rows is udpated
echo 'affected rows> ' . $aff;
echo "<br>";
$result = mysqli_query($conn, $sql_update);
if($result){
    echo 'we updated the record successfully';
}
else{
    echo 'We could not update record';
}
//UPDATE `trip` SET `name` = 'Sushi' WHERE `trip` . `SNo.` = 51;