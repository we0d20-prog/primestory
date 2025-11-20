<!-- الصفحة تتأكّد أولًا من أن مستخدم الأدمن مسجّل دخول ($_SESSION['admin_logged_in']) ثم تعرض واجهة بها:
شريط جانبي (sidebar) يحتوي روابط إدارة (Dashboard, Products, Orders, Change Password, Logout).
زر علوي يطوي/يفتح الشريط الجانبي.
محتوى رئيسي يتزحزح يمينًا أو يسارًا اعتمادًا على حالة الشريط.-->

<?php
session_start();
require 'db.php';

// تحقق أن الأدمن مسجل دخول
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #2c3e50;
            color: #ecf0f1;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            transition: width 0.3s;
            overflow: hidden;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 22px;
            transition: opacity 0.3s;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: background 0.3s;
            white-space: nowrap;
        }

        .sidebar a:hover {
            background: #34495e;
        }

        .sidebar .icon {
            font-size: 18px;
            min-width: 24px;
            text-align: center;
        }

        .sidebar .text {
            transition: opacity 0.3s;
        }

        /* Collapsed sidebar */
        .sidebar.collapsed {
            width: 60px;
        }

        .sidebar.collapsed h2,
        .sidebar.collapsed .text {
            opacity: 0;
            pointer-events: none;
        }

        /* Toggle button */
        .toggle-btn {
            position: fixed;
            top: 10px;
            left: 10px;
            background: #2c3e50;
            color: #fff;
            border: none;
            padding: 10px 12px;
            cursor: pointer;
            border-radius: 4px;
            z-index: 1000;
        }

        /* Main content */
        .main-content {
            margin-left: 220px;
            padding: 20px;
            transition: margin-left 0.3s;
        }

        .main-content.collapsed {
            margin-left: 60px;
        }
    </style>
</head>
<body>

<!-- الزر (toggle) -->
<button class="toggle-btn" onclick="toggleSidebar()">☰</button>

<!-- الشريط الجانبي (sidebar)-->
<div class="sidebar" id="sidebar">
    <h2>📋 Admin</h2>
    <a href="admin_dashboard.php"><span class="icon">🏠</span><span class="text">Dashboard</span></a>
    <a href="admin_products.php"><span class="icon">📦</span><span class="text">Products</span></a>
    <a href="admin_orders.php"><span class="icon">🛒</span><span class="text">Orders</span></a>
    <a href="change_password.php"><span class="icon">🔑</span><span class="text">Change Password</span></a>
    <a href="admin_logout.php"><span class="icon">🚪</span><span class="text">Logout</span></a>
</div>

<!-- المحتوى  -->
<div class="main-content" id="main-content">
    <h1>Welcome to Admin Dashboard 🎉</h1>
    <p>Use the sidebar to navigate between sections.</p>
</div>

    <!--JavaScript وظيفيّة الطي -->  
<script>
    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("collapsed");
        document.getElementById("main-content").classList.toggle("collapsed");
    }
</script>

</body>
</html>