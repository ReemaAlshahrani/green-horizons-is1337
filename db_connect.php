<?php
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "green_horizons_db";

$conn = new mysqli($host, $dbUser, $dbPass, $dbName);

if ($conn->connect_error) {
    die("Database connection failed: " . htmlspecialchars($conn->connect_error));
}

$conn->set_charset("utf8mb4");
?>