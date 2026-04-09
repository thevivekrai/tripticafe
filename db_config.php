<?php
$host = "localhost";
$db_user = "root"; // Default for XAMPP
$db_pass = "";     // Default for XAMPP
$db_name = "north_bengal_db";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>