<?php
// 1. ต้องอยู่บนสุด ห้ามมีช่องว่างก่อน <?php
session_start();

// 2. เช็คสิทธิ์ทันที ถ้าไม่ได้ login ให้เด้งไปหน้า login.php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// 3. เชื่อมต่อฐานข้อมูล
include 'connect.php';
include 'calendar/auto_update.php';

$job_link = !empty($row['job_location_link']) ? $row['job_location_link'] : '#';
$location_btn = ($job_link != '#') ? 
    "<a href='$job_link' target='_blank' class='btn btn-sm btn-outline-danger'><i class='fa-solid fa-location-dot'></i></a>" : 
    "<span class='text-muted'>-</span>";

echo "<td>$location_btn</td>";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ระบบจัดการพนักงาน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .profile-img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 50%;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fa-solid fa-users-gear text-primary"></i> ระบบจัดการพนักงาน</h2>
        <div>
            <a href="calendar/calendar.php" class="btn btn-outline-primary"><i class="fa-solid fa-calendar-days"></i> ตารางกะงาน</a>
            <a href="logout.php" class="btn btn-danger ml-2">ออกจากระบบ</a>
        </div>
    </div>

    <div class="table-container">
        <div class="mb-3">
            <a href="add_employee.php" class="btn btn-success"><i class="fa-solid fa-plus"></i> เพิ่มพนักงานใหม่</a>
        </div>

        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>รูป</th>
                    <th>รหัส</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>สถานะงาน</th>
                    <th>ความพร้อม</th>
                    <th>วันที่เริ่ม</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM employee_info";
                $result = $conn->query($sql);

                while ($row = $result->fetch_assoc()) {
                    $timestamp = strtotime($row['created_at']);
                    $thai_date = date('d/m/', $timestamp) . (date('Y', $timestamp) + 543);
                    $img = !empty($row['profile_img']) ? $row['profile_img'] : 'default.png';

                    // 1. จัดการเรื่องสีและข้อความของ activity_status ก่อน echo
                    $status = $row['activity_status'];
                    $color = "black";
                    if ($status == 'ทำงาน') {
                        $color = "blue";
                    } elseif ($status == 'OT') {
                        $color = "green";
                    } elseif ($status == 'หยุด') {
                        $color = "red";
                    } elseif ($status == 'ลา') {
                        $color = "orange";
                    }

                    // สร้างตัวแปรเก็บ HTML ของสถานะที่มีสี
                    $status_html = "<span style='color: $color; font-weight: bold;'>$status</span>";

                    // 2. ตรวจสอบเงื่อนไข isDisabled สำหรับตัวเลือก ว่าง/ไม่ว่าง
                    $isDisabled = ($status == 'หยุด' || $status == 'ลา') ? 'disabled' : '';

                    // 3. เริ่มแสดงผลแถวของตาราง
                    echo "<tr>
            <form action='update_status.php' method='POST'>
            <input type='hidden' name='emp_id' value='{$row['emp_id']}'>
            
            <td><img src='./uploads/$img' width='40' height='40' style='border-radius:50%; object-fit:cover;'></td>
            <td>{$row['emp_id']}</td>
            <td>{$row['full_name']}</td>
            
            <td>$status_html</td> <td>
                <select name='work_status' onchange='this.form.submit()' $isDisabled>
                    <option value='ว่าง' " . ($row['work_status'] == 'ว่าง' ? 'selected' : '') . ">ว่าง</option>
                    <option value='ไม่ว่าง' " . ($row['work_status'] == 'ไม่ว่าง' ? 'selected' : '') . ">ไม่ว่าง</option>
                </select>
            </td>
            
            <td>$thai_date</td>
            <td>
                <a href='edit_employee.php?id={$row['emp_id']}' class='btn-edit'>แก้ไข</a>
                <a href='delete_data.php?id={$row['emp_id']}' class='btn-delete' onclick='return confirm(\"ยืนยันการลบ?\")'>ลบ</a>
            </td>
            </form>
          </tr>";
                }
                ?>
            </tbody>
            
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>