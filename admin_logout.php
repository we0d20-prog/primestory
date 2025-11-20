<?php
session_start();

// إزالة جميع بيانات الجلسة
session_unset();

// إنهاء الجلسة بالكامل
session_destroy();

// إعادة التوجيه لصفحة تسجيل الدخول
header("Location: admin_login.php");
exit();
?>