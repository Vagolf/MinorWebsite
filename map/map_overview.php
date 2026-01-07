<?php
include '../connect.php';
$today = date('Y-m-d');

// ดึงงานที่มีพิกัดของวันนี้
$sql = "SELECT e.full_name, s.job_name, s.job_location_link 
        FROM employee_schedule s 
        JOIN employee_info e ON s.emp_id = e.emp_id 
        WHERE s.work_date = '$today' AND s.job_location_link != ''";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Job Location Map</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h3><i class="fa-solid fa-map-location-dot"></i> แผนที่ตำแหน่งงานวันนี้ (<?php echo date('d/m/Y'); ?>)</h3>
    <hr>
    
    <div class="row">
        <div class="col-md-4">
            <div class="list-group">
                <?php while($job = $result->fetch_assoc()): ?>
                    <a href="<?php echo $job['job_location_link']; ?>" target="_blank" class="list-group-item list-group-item-action">
                        <strong><?php echo $job['full_name']; ?></strong><br>
                        <small class="text-muted"><?php echo $job['job_name']; ?></small>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
        <div class="col-md-8">
            <div class="alert alert-info">คลิกที่รายชื่อพนักงานเพื่อเปิดแผนที่นำทางไปยังสถานที่ปฏิบัติงาน</div>
        </div>
    </div>
</body>
</html>