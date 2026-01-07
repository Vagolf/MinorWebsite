<?php
include 'connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // คำสั่ง SQL สำหรับลบข้อมูล
    $sql = "DELETE FROM employee_info WHERE emp_id = '$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('ลบข้อมูลเรียบร้อยแล้ว'); window.location='index.php';</script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
$conn->close();
