<?php
include 'connect.php';

// 1. ดึงข้อมูลเดิมออกมาแสดง
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM employee_info WHERE emp_id = '$id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูลพนักงาน</title>
    <style>
        .form-container {
            width: 400px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            margin: 10px 0;
        }

        button {
            background-color: #2196F3;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="form-container">
        <h3>แก้ไขข้อมูลพนักงาน</h3>
        <form action="update_data.php" method="POST">
            รหัสพนักงาน: <input type="text" name="emp_id" value="<?php echo $row['emp_id']; ?>" readonly>
            ชื่อ-นามสกุล: <input type="text" name="full_name" value="<?php echo $row['full_name']; ?>" required>
            Line ID: <input type="text" name="line_id" value="<?php echo $row['line_id']; ?>">
            เบอร์โทร: <input type="text" name="phone_number" value="<?php echo $row['phone_number']; ?>">

            <button type="submit">บันทึกการแก้ไข</button>
        </form>
    </div>

</body>

</html>