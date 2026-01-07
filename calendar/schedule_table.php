<?php
include '../connect.php';
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

// กำหนดเดือนและปีที่ต้องการแสดง (เริ่มต้นที่เดือนปัจจุบัน)
$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');
$days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <style>
        table { border-collapse: collapse; width: 100%; font-size: 12px; }
        th, td { border: 1px solid #ccc; padding: 5px; text-align: center; min-width: 25px; }
        .day-header { background-color: #f2f2f2; font-weight: bold; }
        .name-col { text-align: left; min-width: 150px; background: #fafafa; position: sticky; left: 0; }
        /* สีตามสถานะเหมือนในรูปตัวอย่าง */
        .status-H { background-color: #a3c9f1; } /* วันหยุด */
        .status-ทำงาน { background-color: #ffffff; }
        .status-OT { background-color: #c1f0c1; }
        .status-ลา { background-color: #ffeb9c; }
    </style>
</head>
<body>

<h2>Working Schedule (<?php echo date('F', mktime(0, 0, 0, $month, 1)); ?>)</h2>
<a href="index.php">กลับหน้าหลัก</a> | <a href="calendar/manage_schedule.php">จัดตารางงาน</a>

<div style="overflow-x: auto;">
    <table>
        <thead>
            <tr class="day-header">
                <th class="name-col">Staff Name</th>
                <?php for($d=1; $d<=$days_in_month; $d++): ?>
                    <th><?php echo $d; ?></th>
                <?php endfor; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            // ดึงรายชื่อพนักงานทั้งหมด
            $emps = $conn->query("SELECT emp_id, full_name FROM employee_info");
            while($emp = $emps->fetch_assoc()):
                $eid = $emp['emp_id'];
            ?>
            <tr>
                <td class="name-col"><?php echo $emp['full_name']; ?></td>
                <?php 
                for($d=1; $d<=$days_in_month; $d++): 
                    $current_date = "$year-$month-" . str_pad($d, 2, "0", STR_PAD_LEFT);
                    
                    // ดึงข้อมูลจากตาราง schedule ของวันนี้และพนักงานคนนี้
                    $check = $conn->query("SELECT status_to_update FROM employee_schedule WHERE emp_id='$eid' AND work_date='$current_date'");
                    $data = $check->fetch_assoc();
                    $status = $data ? $data['status_to_update'] : '';
                    
                    // กำหนดตัวย่อตามรูป (เช่น หยุด = H)
                    $display = "";
                    $class = "";
                    if($status == 'หยุด') { $display = "H"; $class = "status-H"; }
                    elseif($status == 'ลา') { $display = "V"; $class = "status-ลา"; }
                    elseif($status == 'OT') { $display = "OT"; $class = "status-OT"; }
                    elseif($status == 'ทำงาน') { $display = "M"; }
                ?>
                    <td class="<?php echo $class; ?>"><?php echo $display; ?></td>
                <?php endfor; ?>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>