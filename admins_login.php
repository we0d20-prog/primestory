<!-- الصفحة هي نموذج تسجيل دخول خاص بالمشرف (admin). سير العمل:
لو المشرف مسجّل دخول مسبقًا يوجّه للوحة التحكم.
عند إرسال النموذج (POST) يجلب سجل الأدمن من قاعدة البيانات حسب username.
يتحقق من كلمة المرور باستخدام password_verify.
عند النجاح ينشئ متغير
عند الفشل يعرض رسالة خطأ مناسبة.-->


<?php
session_start();
require 'db.php';

// تحقق إذا كان المشرف مسجل دخول مسبقًا
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit();
}

$error = "";

//التحقق من إرسال النموذج (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // جلب بيانات المشرف من قاعدة البيانات
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

        // التحقق من كلمة المرور المشفرة
        if ($admin = $res->fetch_assoc()) {
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Username not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body { font-family: Tahoma; background:#f4f6f9; display:flex; justify-content:center; align-items:center; height:100vh; }
        .login-box { background:#fff; padding:30px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); width:350px; }
        h2 { text-align:center; margin-bottom:20px; }
        input { width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc; }
        button { width:100%; padding:10px; background:#0c51b9; color:#fff; font-weight:bold; border:none; border-radius:6px; cursor:pointer; }
        button:hover { background:#ffc107; color:#222; }
        .error { color:red; text-align:center; margin-bottom:10px; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>