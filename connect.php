<?php
$servername = "localhost";
$username = "admin";
$password = ""; // ปกติ XAMPP รหัสผ่านว่างเปล่า
$dbname = "datawebsite";

$conn = new mysqli($servername, $username, $password, $dbname);

// เช็คการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>