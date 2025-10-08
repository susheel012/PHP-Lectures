<?php
//Print with total number of characters in file
// $a = readfile('notes.txt');
// echo $a;
//print only file text
// readfile('notes.txt');
// readfile('in.html');
// 📁 PHP File Handling Basics
// ✅ 1. readfile() Function
// readfile() is a quick way to read and print the contents of a file directly.

// Example:
// php
// Copy
// Edit
// $a = readfile('notes.txt');
// echo $a;
// 🔍 What it does:
// Opens notes.txt
// hello

// Prints its content to the screen

// Returns the total number of characters in the file (stored in $a)

// If you only want to print the file:
// php
// Copy
// Edit
// readfile('notes.txt');
// You can also use it to load .html files:

// php
// Copy
// Edit
// readfile('in.html');
// ✅ 2. fopen() Function
// fopen() is used to open a file and gives you more control compared to readfile().

// Example:
// php
// Copy
// Edit
// $fptr = fopen('notes.txt', "r");
// 🔍 Explanation:
// fopen() opens the file notes.txt

// "r" mode means read only

// $fptr is the file pointer (a reference to the open file)
$fptr = fopen('notes.txt', "r");
if(!$fptr){
    die('unable to open this file. Please enter a valid file name');
}
// ✅ 3. fread() Function
// fread() reads data from a file that was opened with fopen().

// Example:
// php
// Copy
// Edit
// $content = fread($fptr, filesize('notes.txt'));
// 🔍 Explanation:
// Reads the entire file content

// filesize('notes.txt') tells fread() how many bytes to read
$content = fread($fptr, 5);
echo $content;
$content = fread($fptr, filesize('notes.txt'));
echo $content;

// ✅ 4. fclose() Function
// Always close the file after you're done to save memory and resources.

// php
// Copy
// Edit
// fclose($fptr);
// ✅ 5. strlen() Function
// To count how many characters were in the file content:
fclose($fptr);
// php
// Copy
// Edit
// echo strlen($content);
// 🧠 Summary Table

// Function	Purpose
// readfile()	Reads and prints file directly
// fopen()	Opens file and returns file pointer
// fread()	Reads content using the file pointer
// fclose()	Closes the opened file
// filesize()	Gets the size of the file in bytes
// strlen()	Counts characters in a string