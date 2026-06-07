<?php
$host = "localhost";
$user = "root"; // change if needed
$pass = "";     // your MySQL password
$db   = "flight_management";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
