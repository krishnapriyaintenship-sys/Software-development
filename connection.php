<?php

// Database server
$host = "localhost";

// MySQL username
$user = "root";

// MySQL password (XAMPP default is empty)
$password = "";

// Database name
$database = "community_sharing";

// Create database connection
$conn = mysqli_connect($host, $user, $password, $database);

// Check connection
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>