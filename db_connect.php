<?php
// db_connect.php
// simple database connection file

$host = "localhost";
$username = "root";
$password = "";       
$database = "skit_events";

$conn = mysqli_connect($host, $username, $password, $database);

// check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
