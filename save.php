<?php
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from form
    $name = $_POST['username'];
    $email = $_POST['email'];

    // Prepare data
    $data = "Name: $name | Email: $email\n";

    // Save to file
    $file = fopen("users.txt", "a"); // "a" mode means append
    fwrite($file, $data);
    fclose($file);

    echo "Data saved successfully!";
}
?>
