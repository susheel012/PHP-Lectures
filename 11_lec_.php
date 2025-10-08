<?php 
// What are include and require in PHP?
// Both include and require are used to insert the content of one PHP file into another.
// This helps in keeping your code organized and reusable.

// 🧩 1. include
// Includes a file.
// If the file is not found, it will show a warning, but the script will continue running.
include 'db-connect.php';
echo "This is file";
// 🧱 2. require
// Also includes a file.
// But if the file is not found, it throws a fatal error, and the script stops.
require 'db-connect.php';
echo "This is file";


?>