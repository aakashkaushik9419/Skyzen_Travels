<?php
// Database connection settings
$servername = "localhost";
$username = "skyzen";
$password = "Skyzen@2024";
$dbname = "skyzen";

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
?>
