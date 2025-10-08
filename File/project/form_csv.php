<form method="post">
  <label>Name:</label>
  <input type="text" name="username" required><br><br>

  <label>Email:</label>
  <input type="email" name="email" required><br><br>

  <input type="submit" value="Submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['username'];
  $email = $_POST['email'];

  $filePath = "users.csv";
  if (file_exists($filePath)) {

    // Open file in append mode
    $file = fopen($filePath, "a");

    // Write headings if file is new
    if (!file_exists($filePath) || filesize($filePath) == 0) {
      fputcsv($file, ["Name", "Email"]);
    }

    // Write user data
    fputcsv($file, [$name, $email]);
    $file = fopen("users.csv", "r");

    while (!feof($file)) {
      echo fgets($file) . "<br>";
    }
    fclose($file);

    echo "Data saved to CSV with headings!";
  } else {
    echo "File is not created";
  }
}
?>