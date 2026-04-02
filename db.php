<?php
$host = "localhost";
$user = "root";
$pass = ""; // Mặc định của XAMPP là trống
$dbname = "user_system";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>