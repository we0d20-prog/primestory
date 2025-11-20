<!-- استقبال اسم المستخدم وكلمة المرور من النموذج.
البحث عن الأدمن في جدول admins في قاعدة البيانات.
التحقق من كلمة المرور باستخدام password_verify.
إذا كانت صحيحة — إنشاء جلسة وتخزين بيانات الأدمن ثم إعادة التوجيه إلى لوحة التحكم.
إذا فشل التحقق — إظهار رسالة خطأ.-->



<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require 'db.php';  

$error = "";

// لما يضغط زر تسجيل الدخول
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // استعلام للتحقق من وجود الأدمن
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $admin = $res->fetch_assoc();

    if ($admin) {
        // إذا المستخدم موجود → تحقق من كلمة المرور
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "كلمة المرور غير صحيحة!";
        }
    } else {
        $error = "اسم المستخدم غير موجود!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow p-4" style="width: 350px;">
            <div class="text-center mb-3">
                <img src="images/logo.png" alt="PrimeStore Logo" style="width: 80px;">
                <h4 class="mt-2">Admin Login</h4>
            </div>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
                <?php if ($error): ?>
                    <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>