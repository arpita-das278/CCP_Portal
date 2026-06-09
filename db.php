<?php
$host = "localhost:3307:3307";
$user = "root";      // Your MySQL username
$pass = "";          // Your MySQL password
$db   = "my_website";     // Database name
$conn=mysqli_connect($host,$user,$pass,$db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
