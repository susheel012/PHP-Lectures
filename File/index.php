<h1>Php</h1>
<?php
// $fptr = fopen('notes.txt', "r");

// $content = fread($fptr, filesize("notes.txt"));
// echo $content;

// fclose($fptr);
// $file = fopen("notes.txt", "a");
// fwrite($file, "Hello Susheel!\n");
// fwrite($file, "Welcome to PHP file writing.");
// fclose($file);
// $file = fopen("new.txt", "x");


// $file = fopen("notes.txt", "r");
// while(!feof($file)) {
//     echo fgets($file) . "<br>";
// }
// fclose($file);
$file = fopen("notes.txt", "r");
while(!feof($file)) {
    echo fgetc($file) . "<br>";
}
fclose($file);

?>