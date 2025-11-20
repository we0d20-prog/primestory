<!-- التأكد أن المستخدم الحالي أدمن ($_SESSION['is_admin'] == 1).
استقبال بيانات النموذج (username, email, password).
تشفير كلمة المرور بـ password_hash.
التأكد أن الإيميل غير مسجّل مسبقًا.
إدخال السجل الجديد في جدول admins.
عرض رسالة نجاح أو خطأ للمستخدم.-->

<?php
session_start();
require 'db.php';

// إذا المستخدم مو أدمن → نرجعه للصفحة الرئيسية
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: index.php");
    exit();
}

$error = "";// اذا حدث خطا
$success = "";//اذا تمت العمليه بنجاح

if ($_SERVER['REQUEST_METHOD'] == 'POST') { //عندما يتم إرسال النموذج (POST)
    $username = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // تشفير كلمة المرور
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // التحقق إذا الإيميل موجود مسبقاً
    $stmt = $conn->prepare("SELECT id FROM admins WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $error = "This email is already registered for an admin!";
    } else {
        // إدخال الأدمن الجديد
        $stmt = $conn->prepare("INSERT INTO admins (username, email, password) VALUES (?,?,?)");
        $stmt->bind_param("sss", $username, $email, $hashedPassword);
        if ($stmt->execute()) {//ينفذ العمليه
            $success = "New admin registered successfully!";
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
    <title>Admin Registration</title>
    <style>
        body {font-family: Tahoma; background:#f4f6f9; display:flex; justify-content:center; align-items:center; height:100vh;}
        .register-box {background:#fff; padding:30px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); width:380px;}
        h2 {text-align:center; margin-bottom:20px;}
        input {width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc;}
        button {width:100%; padding:10px; background:#0c51b9; color:#fff; font-weight:bold; border:none; border-radius:6px; cursor:pointer;}
        button:hover {background:#ffc107; color:#222;}
        .error {color:red; text-align:center; margin-bottom:10px;}
        .success {color:green; text-align:center; margin-bottom:10px;}
    </style>
</head>
<body>
<div class="register-box">
    <h2>Register New Admin</h2>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <?php if ($success) echo "<p class='success'>$success</p>"; ?>
    <form method="post"><!--نموذج التسجيل-->
        <input type="text" name="username" placeholder="Admin Username" required>
        <input type="email" name="email" placeholder="Admin Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register Admin</button>
    </form>
</div>
</body>
</html>