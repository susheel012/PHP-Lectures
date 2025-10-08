<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select</title>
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
    </style>

    </style>
</head>

<body>
    <h3>
        Select Query
    </h3>
    <a href='08_lec.php'><button class='edit' >Back</button></a>
    <tr>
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
    echo "<br>";
    echo "<br>";
    $sql2 = "SELECT * FROM trip";
    $result2 = mysqli_query($conn, $sql2);
    $num = mysqli_num_rows($result2);
    echo "Total rows in db: " . $num;
    if ($num> 0) {
        // $row = mysqli_fetch_assoc($result2);
        // echo var_dump($row);//Print 1st row from db it is associative array
        // $row = mysqli_fetch_assoc($result2);
        // echo var_dump($row);//Print 2nd row from db
        echo "<table>
            <tr>
                <th>Name</th>
                <th>From</th>
                <th>To</th>
                <th>Date</th>
                <th>Action</th>
            </tr>";

        while ($row = mysqli_fetch_assoc($result2)) {
            echo "
                <td>" . htmlspecialchars($row["name"]) . "</td>
                <td>" . $row["from"] . "</td>
                <td>" . $row["to"] . "</td>
                <td>" . $row["Date"] . "</td>
                <td> 
                <form method='POST' action='delete.php' onsubmit='return confirm('Are you sure?');'>
              <input type='hidden' name='id' value='" . htmlspecialchars($row['SNo.']) . "'>
                    <button type='submit' name='delete'>Delete</button>
                    <a href='edit.php'>Edit</a>
                </td>
              </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No records found.</p>";
    }

    ?>
    <script src="script2.js"></script>
</body>

</html>