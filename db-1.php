<?php
$servername = "localhost";
$username = "root"; // XAMPP default
$password = "";
$database = "library_system";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
