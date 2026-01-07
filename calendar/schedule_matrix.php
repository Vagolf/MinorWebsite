<?php
include '../connect.php';
session_start();

$month = date('m'); $year = date('Y');
$days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
?>

<style>
    .schedule-table { border-collapse: collapse; font-size: 10px; width: 100%; border: 2px solid #000; }
    .schedule-table th, .schedule-table td { border: 1px solid #000; padding: 3px; text-align: center; }
    .header-blue { background-color: #2f5597; color: white; }
    .name-col { text-align: left; background: #fff2cc; position: sticky; left: 0; min-width: 130px; font-weight: bold; }
    
    /* สีตามประเภท */
    .bg-holiday { background-color: #8ea9db !important; }
    .bg-vacation { background-color: #ffc000 !important; }
    .bg-ot { background-color: #c1f0c1 !important; }
    
    .summary-box { background-color: #fce4d6; font-weight: bold; }
    .legend-table { margin-top: 20px; border-collapse: collapse; font-size: 12px; }
    .legend-table td { border: 1px solid #000; padding: 5px 10px; }
</style>

<div style="overflow-x: auto;">
    <table class="schedule-table">
        <thead>
            <tr class="header-blue">
                <th rowspan="2" class="name-col">Staff Name</th>
                <?php for($d=1; $d<=$days_in_month; $d++): ?>
                    <th><?php echo date('D', strtotime("$year-$month-$d")); ?></th>
                <?php endfor; ?>
                <th colspan="4" style="background-color: #ed7d31;">Total</th>
            </tr>
            <tr class="header-blue">
                <?php for($d=1; $d<=$days_in_month; $d++): ?>
                    <th><?php echo $d; ?></th>
                <?php endfor; ?>
                <th>H</th><th>V</th><th>P</th><th>OT</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $emps = $conn->query("SELECT emp_id, full_name FROM employee_info");
            while($emp = $emps->fetch_assoc()):
                $eid = $emp['emp_id'];
                $h=0; $v=0; $p=0; $ot=0;
            ?>
            <tr>
                <td class="name-col"><?php echo $emp['full_name']; ?></td>
                <?php for($d=1; $d<=$days_in_month; $d++): 
                    $curr_date = "$year-$month-".str_pad($d, 2, "0", STR_PAD_LEFT);
                    $q = $conn->query("SELECT s.shift_code, st.color_code FROM employee_schedule s 
                                       LEFT JOIN shift_settings st ON s.shift_code = st.shift_code 
                                       WHERE s.emp_id='$eid' AND s.work_date='$curr_date'");
                    $data = $q->fetch_assoc();
                    $code = $data ? $data['shift_code'] : '';
                    $color = $data ? $data['color_code'] : '#ffffff';

                    if($code == 'H') { $h++; $cls = 'bg-holiday'; }
                    elseif($code == 'V') { $v++; $cls = 'bg-vacation'; }
                    elseif($code == 'P') { $p++; $cls = ''; }
                    elseif(strpos($code, 'OT') !== false) { $ot++; $cls = 'bg-ot'; }
                    else { $cls = ''; }
                ?>
                    <td class="<?php echo $cls; ?>" style="background-color:<?php echo $color; ?>"><?php echo $code; ?></td>
                <?php endfor; ?>
                <td class="summary-box"><?php echo $h; ?></td>
                <td class="summary-box"><?php echo $v; ?></td>
                <td class="summary-box"><?php echo $p; ?></td>
                <td class="summary-box"><?php echo $ot; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<table class="legend-table">
    <tr>
        <td style="background:#8ea9db">H</td><td>วันหยุด</td>
        <td>M1</td><td>07.00 - 16.00</td>
        <td>M4</td><td>11.00 - 20.00</td>
    </tr>
    <tr>
        <td style="background:#ffc000">V</td><td>พักร้อน</td>
        <td>M2</td><td>07.30 - 16.30</td>
        <td>M5</td><td>15.00 - 24.00</td>
    </tr>
    <tr>
        <td style="background:#c1f0c1">OT</td><td>OT</td>
        <td>M3</td><td>08.30 - 17.30</td>
        <td>OT1</td><td>07.00 - 17.00</td>
    </tr>
</table>