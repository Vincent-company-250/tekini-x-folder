<?php
$host = "localhost";
$user = "root";
$pass = ""; // By default in XAMPP
$dbname = "bugesera_db"; // Hindura aha niba database yawe ifite izina rindi

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
