<?php
$today = date('Y-m-d');

// ดึงแผนงานของวันนี้ทั้งหมด
$sql_check = "SELECT emp_id, status_to_update FROM employee_schedule WHERE work_date = '$today'";
$result_check = $conn->query($sql_check);

if ($result_check && $result_check->num_rows > 0) {
    while($row_plan = $result_check->fetch_assoc()) {
        $eid = $row_plan['emp_id'];
        $new_stat = $row_plan['status_to_update'];
        
        // อัปเดตตารางหลักให้ตรงกับแผนงาน
        $conn->query("UPDATE employee_info SET activity_status = '$new_stat' WHERE emp_id = '$eid'");
    }
}
?>