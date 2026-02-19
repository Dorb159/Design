<?php
// Database Configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'sad';

// Create connection
$con = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($con, "utf8mb4");

// Helper function for proper case formatting
function properCase($str) {
    return ucwords(strtolower(trim($str)));
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
