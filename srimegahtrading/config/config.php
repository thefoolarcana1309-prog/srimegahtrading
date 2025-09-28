<?php
$servername = "localhost";
$username = "root";  // ikut setting Laragon/XAMPP
$password = "";
$dbname = "srimegahtrading"; // nama DB kau

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
