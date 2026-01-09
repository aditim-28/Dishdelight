<?php
// MySQL Configuration for XAMPP
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'dishdelight';

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . mysqli_connect_error()]));
}

// Set charset
mysqli_set_charset($conn, 'utf8mb4');
?>
