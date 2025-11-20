<!-- هذا ملف صفحة تسجيل دخول المستخدمين (User Login).
الوظيفة: يتحقق من البريد الإلكتروني وكلمة المرور، وإذا كانت صحيحة يضع معلومات المستخدم في الجلسة 
($_SESSION) ثم يعيد توجيهه إلى الصفحة الرئيسية (index.php).-->

<?php
session_start();
require 'db.php';

// إذا المستخدم مسجّل دخول نرجعه للصفحة الرئيسية
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // جلب المستخدم من قاعدة البيانات
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($user = $res->fetch_assoc()) {
        // التحقق من كلمة المرور
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Email not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <style>
        body {font-family: Tahoma; background:#f4f6f9; display:flex; justify-content:center; align-items:center; height:100vh;}
        .login-box {background:#fff; padding:30px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); width:350px;}
        h2 {text-align:center; margin-bottom:20px;}
        input {width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc;}
        button {width:100%; padding:10px; background:#0c51b9; color:#fff; font-weight:bold; border:none; border-radius:6px; cursor:pointer;}
        button:hover {background:#ffc107; color:#222;}
        .error {color:red; text-align:center; margin-bottom:10px;}
        .register-link {text-align:center; margin-top:10px;}
    </style>
</head>
<body>
<div class="login-box">
    <h2>User Login</h2>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <div class="register-link">
        <p>Don’t have an account? <a href="register.php">Register here</a></p>
    </div>
</div>
</body>
</html>