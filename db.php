<?php
// DB connection - update if your MySQL has password
$host = 'localhost';
$user = 'root';
$pass = 'Mishra@123';      // if you use XAMPP default root has empty password
$db   = 'online_survey';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>
