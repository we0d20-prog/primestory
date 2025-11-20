<!-- الهدف العام من السكربت
السكربت يستعمله الأدمن لحذف منتج من الموقع. الخطوات التي يقوم بها:
يتأكد أن الأدمن مسجّل دخول.
يقرأ id المنتج من POST.
يجلب اسم ملف الصورة من قاعدة البيانات.
يحذف ملف الصورة من مجلد images/ إن كان موجودًا.
يحذف سجل المنتج من جدول products.
يعيد التوجيه إلى صفحة إدارة المنتجات. -->


<?php
if (session_status() == PHP_SESSION_NONE) session_start();
require 'db.php';

// التأكد من تسجيل دخول المشرف
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    // جلب اسم الصورة أولاً
    $stmt = $conn->prepare("SELECT image FROM products WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $image = $row['image'];

        // حذف الصورة من المجلد
        if ($image && file_exists("images/" . $image)) {
            unlink("images/" . $image);
        }
    }

    // حذف المنتج من قاعدة البيانات
    $stmt2 = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
}

// العودة لصفحة إدارة المنتجات
header("Location: admin_products.php");
exit();
?>