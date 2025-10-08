<!DOCTYPE html>
<html>
<head>
    <title>Trip Participants</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>

<h1>Trip Participants</h1>

<?php
// DB connection
$server = "localhost";
$username = "root";
$password = ""; // your DB password
$database = "us_trip";

// Create connection
$conn = new mysqli($server, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data
echo '<form method="POST">
    <label for="gender">Gender</label>
    <select id="gender" name="gender">
        <option value="">Choose</option>
        <option value="female">Female</option>
        <option value="male">Male</option>
    </select>
    <input type="submit" value="Search">
</form>';
$gender = $_POST['gender']; // You can also get this from user input ($_GET or $_POST)
// Fetch data with specific age
echo "$gender";
$sql = "SELECT * FROM trip WHERE Gender = '$gender'";

$result = mysqli_query($conn,$sql);

// Display in table
if ($result->num_rows > 0) {
    echo "<table>
            <tr>
                <th>S.No</th>
                <th>Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Description</th>
                <th>Date/Time</th>
            </tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["SNo"] . "</td>
                <td>" . htmlspecialchars($row["Name"]) . "</td>
                <td>" . $row["Age"] . "</td>
                <td>" . $row["Gender"] . "</td>
                <td>" . $row["Email"] . "</td>
                <td>" . $row["Contact"] . "</td>
                <td>" . $row["Description"] . "</td>
                <td>" . $row["dt"] . "</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No records found.</p>";
}

$conn->close();
?>

</body>
</html>
