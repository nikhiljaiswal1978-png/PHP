<?php
$_servername = "localhost";
$username    = "root";
$password    = "";
$db_name     = "watch_store"; 
$conn = new mysqli($_servername, $username, $password, $db_name);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>
