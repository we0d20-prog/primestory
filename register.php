<!-- الملف هو صفحة تسجيل مستخدم جديد (User Registration).
فعلًا يقوم بـ:
استقبال بيانات النموذج (username, email, password).
التحقق إذا الإيميل مسجّل مسبقًا.
تشفير كلمة المرور بـ password_hash.
إدخال المستخدم الجديد في جدول users.
عرض رسالة نجاح أو خطأ.-->

<?php
session_start();
require 'db.php';

// إذا المستخدم مسجّل دخول نرجعه للصفحة الرئيسية
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // تشفير كلمة المرور
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // التحقق إذا الإيميل موجود
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $error = "Email is already registered!";
    } else {
        // إدخال المستخدم
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?,?,?)");
        $stmt->bind_param("sss", $username, $email, $hashedPassword);
        if ($stmt->execute()) {
            $success = "Registration successful! You can now <a href='login.php'>login</a>.";
        } else {
            $error = "Something went wrong, please try again!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <style>
        body {font-family: Tahoma; background:#f4f6f9; display:flex; justify-content:center; align-items:center; height:100vh;}
        .register-box {background:#fff; padding:30px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); width:380px;}
        h2 {text-align:center; margin-bottom:20px;}
        input {width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc;}
        button {width:100%; padding:10px; background:#0c51b9; color:#fff; font-weight:bold; border:none; border-radius:6px; cursor:pointer;}
        button:hover {background:#ffc107; color:#222;}
        .error {color:red; text-align:center; margin-bottom:10px;}
        .success {color:green; text-align:center; margin-bottom:10px;}
        .login-link {text-align:center; margin-top:10px;}
    </style>
</head>
<body>
<div class="register-box">
    <h2>Create Account</h2>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <?php if ($success) echo "<p class='success'>$success</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>
    <div class="login-link">
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>
</body>
</html>