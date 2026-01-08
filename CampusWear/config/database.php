<?php
// Database Configuration
$host = "localhost:3308";
$user = "root";
$pass = "";
$dbname = "campuswear_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
