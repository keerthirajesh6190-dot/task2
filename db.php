<?php
$host = "localhost";
$user = "root";   // change if you have another user
$pass = "";       // change if your MySQL has a password
$dbname = "blog";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
