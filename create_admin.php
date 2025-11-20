<?php
// create_admin.php
// سكربت لإنشاء أدمن افتراضي إذا لم يكن موجوداً

require 'db.php'; // الاتصال بقاعدة البيانات

$username = 'admin';
$password_plain = 'admin123';

// فحص هل الأدمن موجود؟
$stmt = $conn->prepare("SELECT id FROM admins WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();

//اذا الادمن موجود مسبقا
if ($res && $res->num_rows > 0) {
    echo "✅ Admin already exists.<br>";

    // إذا حاب تعيد تعيين كلمة المرور لـ admin123، فك التعليق عن الأسطر التالية:
    /*
    $hash = password_hash($password_plain, PASSWORD_DEFAULT);
    $stmt2 = $conn->prepare("UPDATE admins SET password=? WHERE username=?");
    $stmt2->bind_param("ss", $hash, $username);
    $stmt2->execute();
    echo "🔑 Password reset to: $password_plain";
    */
} else {
    // إنشاء الأدمن الجديد
    $hash = password_hash($password_plain, PASSWORD_DEFAULT);
    $stmt2 = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $stmt2->bind_param("ss", $username, $hash);


    //تنفيذ الإدخال والتحقق من النتيجة
    if ($stmt2->execute()) {
        echo "🎉 Admin created successfully!<br>";// إذا تمت العملية بنجاح يطبع رسالة نجاح
        echo "Username: $username <br>";
        echo "Password: $password_plain <br>";
    } else {
        echo "❌ Error creating admin: " . $conn->error;
    }
}
?>