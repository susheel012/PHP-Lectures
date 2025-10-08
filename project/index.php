<?php
$submitted = false;
if(isset($_POST['name'])){


 $server = "localhost";
 $user_name = "root";
 $password = "";
 $con = mysqli_connect($server, $user_name, $password);
 if(!$con){
    die("Connection to this db failed due to" . mysqli_connect_error());
 }
//  else{
//     echo "Success Connecting to the db";
//  }
$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$Email = $_POST['Email'];
$Cno = $_POST['Cno'];
$desc = $_POST['desc'];
 $sql = "INSERT INTO `us_trip`.`trip` ( `Name`, `Age`, `Gender`, `Email`, `Contact`, `Description`, `dt`) 
 VALUES
  ( '$name', '$age', '$gender', '$Email', '$Cno', '$desc', current_timestamp());";
 if($con->query($sql)  == True){
    $submitted= true;
 }
 else{
        echo "Error:  $sql <br> $con->error";
 }
 $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome Travel Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container1">
        <div class="box">
            <h3>Welcome to Travel form of APTECH</h3>
            <p>Enter your details and submit this form to confirm your participation</p>
            <?php
            if($submitted == true){
    
                echo `<p style="color: rgb(255, 255, 255); font-size: 20px;">Thanks for submiting your form and we are happy to see you in USA </p>`;
            }
            ?>
            <!-- //Post method is secure because it can't show your data in URL and get shows -->
            <form action="index.php" method="post">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" placeholder="Enter your name">
                <label for="age">Age</label>
                <input type="text" name="age" id="age" placeholder="Enter your age">
                <label for="gender">Gender</label>
                <input type="text" name="gender" id="gender" placeholder="Enter your Gender">
                <label for="Email">Email</label>
                <input type="email" name="Email" id="Email" placeholder="Enter your Email">
                <label for="Cno">Contact No </label>
                <input type="tel" name="Cno" id="Cno" placeholder="Enter your Contact No. ">
                <label for="desc">Description </label>
                <textarea name="desc" id="desc" placeholder="Enter any other information here..."></textarea>
                <button class="btn">Submit</button>
                <button class="btn-reset">Reset</button>
            </form>
        </div>
    </div>
</body>
</html>