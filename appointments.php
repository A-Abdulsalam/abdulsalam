<?php
session_start();
include 'config.php';

// 1. جلب قائمة الأطباء لعرضهم في القائمة المنسدلة
$doctors_query = mysqli_query($conn, "SELECT id, full_name FROM users WHERE role='doctor'");

// 2. جلب قائمة المرضى
$patients_query = mysqli_query($conn, "SELECT id, name FROM patients");

// 3. معالجة طلب الحجز عند الضغط على الزر
if (isset($_POST['book_now'])) {
    $p_id = $_POST['patient_id'];
    $d_id = $_POST['doctor_id'];
    $date = $_POST['app_date'];

    $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, status) 
            VALUES ('$p_id', '$d_id', '$date', 'pending')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('تم حجز الموعد بنجاح');</script>";
    }
}
?>

<!DOCTYPE html>
<html dir="rtl">
<head>
    <link rel="stylesheet" href="style.css">
    <title>حجز المواعيد</title>
</head>
<body>

    <div class="login-box" style="width: 600px;">
        <h2>🗓 حجز موعد جديد</h2>
        <form method="POST">
            <label>اختر المريض:</label>
            <select name="patient_id" required>
                <?php while($p = mysqli_fetch_assoc($patients_query)) {
                    echo "<option value='".$p['id']."'>".$p['name']."</option>";
                } ?>
            </select>

            <label>اختر الطبيب:</label>
            <select name="doctor_id" required>
                <?php while($d = mysqli_fetch_assoc($doctors_query)) {
                    echo "<option value='".$d['id']."'>".$d['full_name']."</option>";
                } ?>
            </select>

            <label>تاريخ ووقت الموعد:</label>
            <input type="datetime-local" name="app_date" required>

            <button type="submit" name="book_now">تأكيد الحجز</button>
        </form>
    </div>
</body>
</html>