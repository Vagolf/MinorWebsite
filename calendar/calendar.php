<?php 
include '../connect.php'; 
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8' />
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js'></script>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        #calendar { max-width: 900px; margin: 0 auto; }
        .btn-back { background: #666; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div style="margin-bottom: 20px; overflow: hidden;">
    <div style="float: left;">
        <a href="../index.php" class="btn-back" style="background: #666; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px;"> < กลับหน้าหลัก</a>
        
        <a href="manage_schedule.php" class="btn-add" style="background:#FF9800; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; margin-left:10px;">+ เพิ่มตารางงาน (หยุด/ลา/OT)</a>
    </div>

    <h2 style="text-align:center; margin-top: 50px;">ปฏิทินแผนงานพนักงาน</h2>
    
    <div id='calendar' style="margin-top: 20px;"></div>
</div>

    <?php
    // ดึงข้อมูลจากตาราง schedule เชื่อมกับชื่อพนักงาน
    $events = [];
    $sql = "SELECT s.*, e.full_name FROM employee_schedule s 
            JOIN employee_info e ON s.emp_id = e.emp_id";
    $result = $conn->query($sql);

    while($row = $result->fetch_assoc()) {
        // กำหนดสีตามสถานะ
        $color = '#2196F3'; // ทำงาน (น้ำเงิน)
        if($row['status_to_update'] == 'หยุด') $color = '#f44336'; // แดง
        if($row['status_to_update'] == 'ลา') $color = '#ff9800';   // ส้ม
        if($row['status_to_update'] == 'OT') $color = '#4CAF50';   // เขียว

        $events[] = [
            'title' => $row['full_name'] . " (" . $row['status_to_update'] . ")",
            'start' => $row['work_date'],
            'backgroundColor' => $color,
            'borderColor' => $color
        ];
    }
    ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'th', // ภาษาไทย
                events: <?php echo json_encode($events); ?> // นำข้อมูลจาก PHP ใส่ในปฏิทิน
            });
            calendar.render();
        });
    </script>
</body>
</html>