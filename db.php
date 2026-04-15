<?php
$host = "localhost";
$user = "root";
$pass = "8115@8115";
$dbname = "auto_class_system";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
