<?php
session_start();
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // ค้นหา Username และ Password ในตาราง account
    $sql = "SELECT * FROM account WHERE username = '$user' AND password = '$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['username'] = $user; // สร้าง Session เพื่อบอกว่าล็อกอินแล้ว
        header("Location: index.php"); // ส่งไปหน้าจัดการพนักงาน
    } else {
        echo "<script>alert('Username หรือ Password ไม่ถูกต้อง!'); window.location='login.php';</script>";
    }
}
$conn->close();
?>