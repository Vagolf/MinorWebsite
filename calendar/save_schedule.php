<?php
include '../connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emp_id = $_POST['emp_id'];
    $work_date = $_POST['work_date'];
    $status = $_POST['status_to_update'];

    $sql = "INSERT INTO employee_schedule (emp_id, work_date, status_to_update) VALUES ('$emp_id', '$work_date', '$status')";
    if ($conn->query($sql)) {
        echo "<script>alert('บันทึกตารางงานแล้ว'); window.location='calendar.php';</script>";
    }
}
