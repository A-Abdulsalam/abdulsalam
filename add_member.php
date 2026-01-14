<?php
include 'config.php';

if (isset($_POST['add_patient'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    
    $sql = "INSERT INTO patients (name, age, phone) VALUES ('$name', '$age', '$phone')";
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('تم إضافة المريض بنجاح'); window.location='dashboard.php';</script>";
    }
}

if (isset($_POST['add_doctor'])) {
    $name = $_POST['name'];
    $user = $_POST['username'];
    $pass = $_POST['password']; // يفضل تشفيرها

    $sql = "INSERT INTO users (username, password, full_name, role) VALUES ('$user', '$pass', '$name', 'doctor')";
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('تم إضافة الطبيب بنجاح'); window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html dir="rtl">
<head>
    <link rel="stylesheet" href="style.css">
    <title>إضافة عضو جديد</title>
</head>
<body>


    <div class="login-box" style="width: 500px;">
        <h2>إضافة مريض جديد</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="اسم المريض" required>
            <input type="number" name="age" placeholder="العمر" required>
            <input type="text" name="phone" placeholder="رقم الهاتف" required>
            <button type="submit" name="add_patient" style="background:#3498db;">حفظ المريض</button>
        </form>

        <hr>

        <h2>إضافة طبيب جديد (للمدير فقط)</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="اسم الدكتور" required>
            <input type="text" name="username" placeholder="اسم المستخدم للدخول" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <button type="submit" name="add_doctor" style="background:#e67e22;">حفظ الطبيب</button>
        </form>
        
    </div>
</body>
</html>
