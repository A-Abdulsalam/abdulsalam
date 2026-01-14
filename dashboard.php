<?php
session_start();
// التحقق من أن المستخدم قام بتسجيل الدخول فعلاً
if (!isset($_SESSION['user'])) {
    header("location: index.php");
    exit();
}

include 'config.php';
$role = $_SESSION['role'];
$full_name = $_SESSION['user'];

// إحصائيات سريعة للمدير فقط
$profit = 0;
$patients_count = 0;
if ($role == 'admin') {
    $res = mysqli_query($conn, "SELECT SUM(amount) as total FROM invoices WHERE status='paid'");
    $row = mysqli_fetch_assoc($res);
    $profit = $row['total'] ?? 0;

    $res2 = mysqli_query($conn, "SELECT COUNT(id) as count FROM patients");
    $row2 = mysqli_fetch_assoc($res2);
    $patients_count = $row2['count'];
}
?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم النظام الطبي</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* تنسيقات إضافية خاصة بلوحة التحكم */
        .dashboard-wrapper { display: flex; min-height: 100vh; background: #f0f2f5; }
        
        .sidebar { 
            width: 260px; background: #2c3e50; color: white; 
            padding: 20px; display: flex; flex-direction: column;
        }

        .main-content { flex: 1; padding: 40px; }

        .header-bar { 
            display: flex; justify-content: space-between; align-items: center;
            background: white; padding: 15px 30px; border-radius: 10px; margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .stats-container { display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap; }
        
        .stat-card {
            background: white; padding: 20px; border-radius: 12px;
            flex: 1; min-width: 200px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-right: 5px solid #3498db;
        }

        .grid-menu { 
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
            gap: 20px; 
        }

        .menu-item {
            background: white; padding: 25px; border-radius: 15px; text-align: center;
            text-decoration: none; color: #333; transition: 0.3s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #eee;
        }

        .menu-item:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .menu-item i { font-size: 40px; color: #3498db; margin-bottom: 15px; }
        .menu-item h3 { margin: 10px 0; color: #2c3e50; }
        
        .logout-btn { 
            margin-top: auto; padding: 10px; background: #e74c3c; 
            color: white; text-align: center; text-decoration: none; border-radius: 5px;
        }
    </style>
</head>
<body style="display: block; margin: 0; background: #f0f2f5;">

<div class="dashboard-wrapper">
    <div class="sidebar">
        <h2>نظام المستشفى</h2>
        <p>مرحباً بك، <br><strong><?php echo $full_name; ?></strong></p>
        <p style="font-size: 0.8em; color: #bdc3c7;">الصلاحية: <?php echo $role; ?></p>
        <hr style="width:100%; border: 0.5px solid #444;">
        
        <a href="logout.php" class="logout-btn">تسجيل الخروج</a>
    </div>

    <div class="main-content">
        <div class="header-bar">
            <h2>لوحة التحكم الرئيسية</h2>
            <span><?php echo date('Y-m-d'); ?></span>
        </div>

        <?php if($role == 'admin'): ?>
        <div class="stats-container">
            <div class="stat-card">
                <small>إجمالي الأرباح</small>
                <h3><?php echo number_format($profit, 2); ?> $</h3>
            </div>
            <div class="stat-card" style="border-right-color: #2ecc71;">
                <small>عدد المرضى المسجلين</small>
                <h3><?php echo $patients_count; ?> مريض</h3>
            </div>
        </div>
        <?php endif; ?>

        <div class="grid-menu">
            
            <?php if($role == 'admin' || $role == 'receptionist'): ?>
            <a href="add_member.php" class="menu-item">
                <h3>👥 إدارة المرضى</h3>
                <p>إضافة وتعديل بيانات المرضى الجدد</p>
            </a>
            <?php endif; ?>

            <?php if($role == 'admin'): ?>
            <a href="add_member.php" class="menu-item" style="border-top: 4px solid #e67e22;">
                <h3>👨‍⚕️ إدارة الأطباء</h3>
                <p>إضافة أطباء جدد للنظام</p>
            </a>
            <a href="billing.php" class="menu-item" style="border-top: 4px solid #2ecc71;">
                <h3>💰 الفواتير والتقارير</h3>
                <p>متابعة الدخل المادي والفواتير</p>
            </a>
            <?php endif; ?>

            <?php if($role == 'doctor'): ?>
            <a href="medical_records.php" class="menu-item">
                <h3>📝 سجلات المرضى</h3>
                <p>كتابة التشخيص والتقارير الطبية</p>
            </a>
            <a href="#" class="menu-item">
                <h3>📅 مواعيد اليوم</h3>
                <p>عرض قائمة المواعيد المحجوزة</p>
            </a>
            <?php endif; ?>

            <?php if($role == 'patient'): ?>
            <a href="#" class="menu-item">
                <h3>🏥 حجز موعد</h3>
                <p>اختر الطبيب والوقت المناسب</p>
            </a>
            <a href="#" class="menu-item">
                <h3>📄 ملفي الطبي</h3>
                <p>عرض نتائج الفحوصات والتقارير</p>
            </a>
            <?php endif; ?>

            <?php if($role == 'admin' || $role == 'receptionist' || $role == 'doctor'): ?>
<a href="appointments.php" class="menu-item" style="border-top: 4px solid #9b59b6;">
    <h3>📅 جدول المواعيد</h3>
    <p>عرض وإدارة مواعيد المرضى</p>
</a>
<?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>