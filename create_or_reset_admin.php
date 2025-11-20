<?php
// create_or_reset_admin.php
// سكربت لإنشاء أدمن افتراضي إذا لم يكن موجود أو إعادة تعيين كلمة المرور إذا كان موجوداً
// ملاحظة: هذا الملف سيحذف نفسه بعد التنفيذ لمزيد من الأمان.

require 'db.php'; 

$username = 'admin';
$password_plain = 'admin123';

// توليد كلمة مرور مشفرة
$hash = password_hash($password_plain, PASSWORD_DEFAULT);

// التحقق إذا الأدمن موجود
$stmt = $conn->prepare("SELECT id FROM admins WHERE username = ? LIMIT 1");
if (!$stmt) {
    echo "❌ Prepare failed: " . $conn->error;
    exit;
}
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows > 0) {
    // الأدمن موجود → تحديث كلمة المرور
    $stmt2 = $conn->prepare("UPDATE admins SET password=? WHERE username=?");
    if (!$stmt2) {
        echo "❌ Prepare failed: " . $conn->error;
        exit;
    }
    $stmt2->bind_param("ss", $hash, $username);
    if ($stmt2->execute()) {
        echo "🔑 Admin already existed — password has been reset.<br>";
        echo "Username: <strong>{$username}</strong><br>";
        echo "Password: <strong>{$password_plain}</strong><br>";
    } else {
        echo "❌ Error updating password: " . $conn->error;
        // لا نحذف الملف إذا فشل التنفيذ
        exit;
    }
} else {
    // الأدمن غير موجود → إنشاء جديد
    $stmt2 = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    if (!$stmt2) {
        echo "❌ Prepare failed: " . $conn->error;
        exit;
    }
    $stmt2->bind_param("ss", $username, $hash);
    if ($stmt2->execute()) {
        echo "🎉 Admin created successfully!<br>";
        echo "Username: <strong>{$username}</strong><br>";
        echo "Password: <strong>{$password_plain}</strong><br>";
    } else {
        echo "❌ Error creating admin: " . $conn->error;
        // لا نحذف الملف إذا فشل التنفيذ
        exit;
    }
}

// === حذف الملف نفسه لرفع مستوى الأمان ===
$self = FILE;
if (is_writable($self)) {
    // تأكيد للمستخدم قبل الحذف — نطبع رسالة ثم نحذف
    echo "<p style='color:green; margin-top:10px;'>This script will now delete itself for security.</p>";
    // مسح الملف
    @unlink($self);
    if (!file_exists($self)) {
        echo "<p style='color:green;'>Self-deletion successful. Do not forget to change default password after login.</p>";
    } else {
        echo "<p style='color:orange;'>Warning: Failed to delete the script automatically. Please remove <code>{$self}</code> manually.</p>";
    }
} else {
    echo "<p style='color:orange;'>Note: script file is not writable, so it could not delete itself. Please delete <code>{$self}</code> manually.</p>";
}
?>