<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Holidays</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #888;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }
        a{
            color: black;
            text-decoration: none;
        }
        button{
            padding: 10px;
            cursor: pointer;
            margin-top: 10px;
        }
    </style>

    </style>
</head>

<body>
    <h3>
        Ways to connect to MySql DB
    </h3>
    <form class="form" method="POST">
        <input type="text" name="name" id="name" placeholder="Enter your name">
        <input type="text" name="from" id="from" placeholder="From">
        <input type="text" name="to" id="to" placeholder="To">
        <input type="date" name="date" id="date" placeholder="Enter your plan date" min="today">
        <input type="submit" value="Submit" name="submit">
    </form>
    <a href="09_lec.php"><button>View Data</button></a>
    <?php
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
    if (!$conn) {
        die("Sorry we failed to connect " . mysqli_connect_error());
    } else {
        echo "connection was succesfull";
    }
    // not auto increment in SNO
    // $sql = 'INSERT INTO `trip` (`sno`,`name`, `dest`)
    // VALUES (1,"Susheel", "Australia")';
    // auto increment in SNO
    //Add data with user input
    // $name1 = $_POST['name'];
    // $dest1 = $_POST['dest'];
    // $date = $_POST['date'];

    if (isset($_post['submit'])) {
        $name1 = $_POST['name'] ?? '';
        $from = $_POST['from'] ?? '';
        $to = $_POST['to'] ?? '';
        $date = $_POST['date'] ?? '';
        // Avoid inserting empty fields
        if (!empty($name1) && !empty($from) && !empty($to) && !empty($date)) {
            $sql = "INSERT INTO `trip` (`name`, `from`, `to`, `Date`) VALUES ('$name1', '$from', '$to', '$date')";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                echo "Data was uploaded successfully <br>";
            } else {
                echo "Data was not uploaded<br>" . mysqli_error($conn);
            }
        }
    }
    echo "<br>";
    echo "<br>";
    ?>
    <script src="script2.js"></script>
</body>

</html>