<?php
include 'config.php';

// إضافة فاتورة
if(isset($_POST['create_invoice'])){
    $p_id = $_POST['patient_id'];
    $amount = $_POST['amount'];
    mysqli_query($conn, "INSERT INTO invoices (patient_id, amount) VALUES ('$p_id', '$amount')");
}

// جلب الفواتير للعرض
$invoices = mysqli_query($conn, "SELECT invoices.*, patients.name FROM invoices JOIN patients ON invoices.patient_id = patients.id");
?>

<!DOCTYPE html>
<html dir="rtl">
<head>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background-color: #2c3e50; color: white; }
    </style>
</head>
<body>
    <div class="main-content">
        <h2>إدارة الفواتير</h2>
        <form method="POST" class="card" style="width: 100%;">
            <input type="number" name="patient_id" placeholder="رقم المريض (ID)" required>
            <input type="number" name="amount" placeholder="المبلغ" required>
            <button type="submit" name="create_invoice">إصدار فاتورة</button>
        </form>

        <table>
            <tr>
                <th>رقم الفاتورة</th>
                <th>اسم المريض</th>
                <th>المبلغ</th>
                <th>الحالة</th>
                <th>التاريخ</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($invoices)): ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['amount']; ?> ريال</td>
                <td><?php echo ($row['status'] == 'paid') ? 'مدفوعة' : 'انتظار'; ?></td>
                <td><?php echo $row['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>