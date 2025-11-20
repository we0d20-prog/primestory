<!-- 
 هذه صفحة تغيير كلمة مرور المشرف (Admin). تسير العملية كالتالي:
تتحقّق أن الأدمن مسجّل دخول ($_SESSION['admin_logged_in']).
عند إرسال النموذج (POST) تقرأ: كلمة المرور الحالية، الجديدة، وتأكيد الجديدة.
تجلب الباسورد المخبأ من جدول admins بحسب $_SESSION['admin_id'].
تتحقق من الصحّة: هل كلمة المرور الحالية تطابق الهاش (password_verify)؟ هل الباسورد الجديد يطابق التأكيد؟
إن نجح كل شيء — تهشّر الباسورد الجديد بـ password_hash() وتحدّث السجل في DB.
تعرض رسالة نجاح أو خطأ في أعلى النموذج.-->

<?php
session_start();
require 'db.php';

// ✅ التحقق من تسجيل دخول الأدمن
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$error = "";
$success = "";

// ✅ عند إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // 🔹 جلب كلمة المرور القديمة من قاعدة البيانات
    $stmt = $conn->prepare("SELECT password FROM admins WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin) {
        // 🔹 التحقق من كلمة المرور الحالية
        if (password_verify($current_password, $admin['password'])) {
            // 🔹 التحقق من تطابق كلمة المرور الجديدة مع التأكيد
            if ($new_password === $confirm_password) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE admins SET password=? WHERE id=?");
                $update->bind_param("si", $hashed, $_SESSION['admin_id']);
                if ($update->execute()) {
                    $success = "✅ Password changed successfully.";
                } else {
                    $error = "❌ Error while updating password.";
                }
            } else {
                $error = "⚠️ New password and confirmation do not match.";
            }
        } else {
            $error = "❌ Current password is incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Change Password | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
        .container {
            max-width: 450px;
            margin-top: 80px;
        }
        .form-label {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card p-4">
        <div class="text-center mb-3">
            <img src="images/logo.png" alt="Logo" style="width: 80px;">
            <h4 class="mt-2">Change Password</h4>
            <hr>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success text-center"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-lock-fill"></i> Update Password
            </button>

            <div class="text-center mt-3">
                <a href="admin_dashboard.php" class="text-secondary text-decoration-none">🔙 Back to Dashboard</a>
            </div>
        </form>
    </div>
</div>

<!-- أيقونات Bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</body>
</html>