<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    // استخدام trim لإزالة أي مسافات زائدة قد يكتبها المستخدم بالخطأ
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    // حماية النظام من الاختراق (SQL Injection)
    $user = mysqli_real_escape_string($conn, $user);
    $pass = mysqli_real_escape_string($conn, $pass);

    $query = "SELECT * FROM users WHERE username='$user' AND password='$pass' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user'] = $row['full_name'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['user_id'] = $row['id'];
        
        header("location: dashboard.php");
        exit(); 
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>دخول النظام الطبي</title>
</head>
<body>
    <div class="login-box">
        <h2>نظام ادارة عيادة</h2>
        <form method="POST" autocomplete="off">
    
    <input type="text" name="username" placeholder="اسم المستخدم" required autocomplete="off">
    
    <input type="password" name="password" placeholder="كلمة المرور" required autocomplete="new-password">
    
    <button type="submit" name="login">دخول</button>
</form>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    </div>
</body>
</html>