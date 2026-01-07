<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emp_id = $_POST['emp_id'];
    $full_name = $_POST['full_name'];
    $line_id = $_POST['line_id'];
    $phone_number = $_POST['phone_number'];
    $work_status = $_POST['work_status'];
    $activity_status = $_POST['activity_status'];

    // 1. ตรวจสอบก่อนว่ามีรหัสพนักงานนี้ในระบบหรือยัง
    $check_sql = "SELECT emp_id FROM employee_info WHERE emp_id = '$emp_id'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        echo "<script>alert('ผิดพลาด: รหัสพนักงาน $emp_id มีอยู่ในระบบแล้ว!'); window.history.back();</script>";
        exit();
    }

    // 2. จัดการเรื่องรูปภาพ (เปลี่ยนชื่อไฟล์เป็น รหัสพนักงาน)
    $img_name = "default.png"; // ค่าเริ่มต้น
    if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] == 0) {
        $extension = pathinfo($_FILES['profile_img']['name'], PATHINFO_EXTENSION); // นามสกุลไฟล์ เช่น jpg, png
        $img_name = $emp_id . "." . $extension; // ตั้งชื่อใหม่เป็น EMP004.jpg
        $folder = "./uploads/" . $img_name;
        
        move_uploaded_file($_FILES['profile_img']['tmp_name'], $folder);
    }

    // 3. บันทึกลงฐานข้อมูล
    $sql = "INSERT INTO employee_info (emp_id, full_name, line_id, phone_number, profile_img, work_status, activity_status) 
            VALUES ('$emp_id', '$full_name', '$line_id', '$phone_number', '$img_name', '$work_status', '$activity_status')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('บันทึกข้อมูลเรียบร้อยแล้ว!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>