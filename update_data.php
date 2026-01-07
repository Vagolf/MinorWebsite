<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emp_id = $_POST['emp_id'];
    $full_name = $_POST['full_name'];
    $line_id = $_POST['line_id'];
    $phone_number = $_POST['phone_number'];
    $work_status = $_POST['work_status'];
    $activity_status = $_POST['activity_status'];

    // คำสั่ง SQL สำหรับอัปเดตข้อมูล
    $sql = "UPDATE employee_info SET 
            full_name = '$full_name', 
            line_id = '$line_id', 
            phone_number = '$phone_number', 
            work_status = '$work_status', 
            activity_status = '$activity_status' 
            WHERE emp_id = '$emp_id'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('แก้ไขข้อมูลสำเร็จ!'); window.location='index.php';</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
$conn->close();
?>