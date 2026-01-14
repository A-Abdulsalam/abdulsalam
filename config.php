<?php
// البيانات التي نسختها من خطوة رقم 4
$host = "sqlXXX.infinityfree.com"; // الـ Hostname الخاص بك
$user = "if0_XXXXXXX";             // الـ Username الخاص بك
$pass = "Your_Account_Password";   // كلمة مرور حساب الاستضافة (تجدها في Account Details)
$db   = "if0_XXXXXXX_hospital_db"; // اسم قاعدة البيانات الكامل

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("خطأ في الاتصال بالسيرفر السحابي");
}
mysqli_set_charset($conn, "utf8");
?>