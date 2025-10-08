<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update records</title>
</head>

<body>
    <h3>
        Update the data
    </h3>
    <?php
    $name = $from = $to = $date = '';
    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $from = $_POST['from'];
        $to = $_POST['to'];
        $date = $_POST['date'];
        $servername = 'localhost';
        $username = 'root';
        $pass = "";
        $database = 'dbsushi';

        //Create a connection object
        $conn = mysqli_connect($servername, $username, $pass, $database);
        $sql = "UPDATE `trip` SET `name` = '$name', `from` = '$from', `to` = '$to', `Date` = '$date' WHERE `trip`. `SNo.` = $id";
        $result = mysqli_query($conn, $sql);
        // Redirect back to main page
        header("Location: 09_lec.php");
        exit;
    }
    ?>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>" />
        <input type="text" name="name" placeholder="Enter your name" value="<?php echo htmlspecialchars($name); ?>" required />
        <input type="text" name="from" placeholder="From" value="<?php echo htmlspecialchars($from); ?>" required />
        <input type="text" name="to" placeholder="To" value="<?php echo htmlspecialchars($to); ?>" required />
        <input type="date" name="date" value="<?php echo htmlspecialchars($date); ?>" required />
        <input type="submit" name="edit" value="Submit" />
    </form>
</body>

</html>