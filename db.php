
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dineflow";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Unable to connect to the database. Please try again later.");
}

// Set UTF-8 character encoding
$conn->set_charset("utf8mb4");
?>
