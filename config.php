<?php
$host = "localhost"; // Change if hosted elsewhere
$user = "root"; // Database username
$password = ""; // Database password
$dbname = "final_db"; // Change to your actual database name
$port = 3307; // Specify the custom MySQL port

// Create connection
$conn = mysqli_connect($host, $user, $password, $dbname, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
