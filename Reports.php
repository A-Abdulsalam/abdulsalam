<?php
// حساب إجمالي الأرباح
$profit_query = mysqli_query($conn, "SELECT SUM(amount) as total FROM invoices WHERE status='paid'");
$profit = mysqli_fetch_assoc($profit_query)['total'];

// حساب عدد المرضى
$patients_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM patients"));

// حساب المواعيد اليوم
$today = date('Y-m-d');
$app_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM appointments WHERE DATE(appointment_date) = '$today'"));
?>

<div class="report-section">
    <div class="card" style="background:#2ecc71; color:white;">
        <h4>إجمالي الأرباح</h4>
        <h2><?php echo number_format($profit, 2); ?> $</h2>
    </div>
    <div class="card" style="background:#3498db; color:white;">
        <h4>عدد المرضى</h4>
        <h2><?php echo $patients_count; ?></h2>
    </div>
    <div class="card" style="background:#9b59b6; color:white;">
        <h4>مواعيد اليوم</h4>
        <h2><?php echo $app_count; ?></h2>
    </div>
</div>