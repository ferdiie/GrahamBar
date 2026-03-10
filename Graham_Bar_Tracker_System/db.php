<?php
// db.php - Central Database Configuration

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "graham_bar_tracker";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set charset to handle special characters correctly
$conn->set_charset("utf8mb4");
?>