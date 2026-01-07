<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emp_id = $_POST['emp_id'];
    $activity = $_POST['activity_status'];
    $work = isset($_POST['work_status']) ? $_POST['work_status'] : null;

    // เงื่อนไข: ถ้าเลือก "หยุด" หรือ "ลา" ให้เซ็ตสถานะ "ว่าง/ไม่ว่าง" เป็นค่าว่างหรือตามใจคุณ
    if ($activity == 'หยุด' || $activity == 'ลา') {
        $sql = "UPDATE employee_info SET activity_status = '$activity', work_status = 'ไม่พร้อมทำงาน' WHERE emp_id = '$emp_id'";
    } else {
        // ถ้าทำงานหรือ OT ให้อัปเดตตามที่เลือก
        $sql = "UPDATE employee_info SET activity_status = '$activity', work_status = '$work' WHERE emp_id = '$emp_id'";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php"); // อัปเดตเสร็จแล้วกลับมาหน้าเดิมทันที
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>