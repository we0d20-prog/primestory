<!-- التحقق أن المستخدم الحالي أدمن ($_SESSION['admin_logged_in']).
حذف مستخدم (عبر رابط GET ?delete=ID) — اختياري.
جلب كل المستخدمين من جدول users وترتيبهم حسب created_at ثم عرضهم في جدول مع زر حذف لكل مستخدم.-->

<?php
session_start();
require 'db.php';

// 🛡️ حماية الصفحة: لازم الأدمن يكون مسجل دخول
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ حذف مستخدم (اختياري)
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    header("Location: admin_users.php");
    exit();
}

// ✅ جلب جميع المستخدمين
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users</title>
  <style>
    body {font-family: Tahoma; background:#f4f6f9; padding:20px;}
    h1 {text-align:center; margin-bottom:20px;}
    table {width:100%; border-collapse: collapse; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1);}
    th,td {border:1px solid #ccc; padding:10px; text-align:center;}
    th {background:#0c51b9; color:#fff;}
    .delete-btn {
        background:#dc3545; 
        color:#fff; 
        padding:5px 10px; 
        border:none; 
        border-radius:5px;
        cursor:pointer;
        text-decoration:none;
    }
    .delete-btn:hover {background:#b02a37;}
    .back-link {display:inline-block; margin-bottom:15px; text-decoration:none; color:#0c51b9;}
    .back-link:hover {text-decoration:underline;}
  </style>
</head>
<body>

<h1>👤 Manage Users</h1>
<a href="admin_dashboard.php" class="back-link">🏠 Back to Dashboard</a>
<hr>

<?php if($users->num_rows > 0): ?><!--عرض جدول المستخدمين-->
<table>
  <tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Registered At</th>
    <th>Action</th>
  </tr>
  <?php while($user = $users->fetch_assoc()): ?><!--عرض كل مستخدم داخل الجدول-->
    <tr>
      <td><?= $user['id'] ?></td>
      <td><?= htmlspecialchars($user['name']) ?></td>
      <td><?= htmlspecialchars($user['email']) ?></td>
      <td><?= htmlspecialchars($user['phone']) ?></td>
      <td><?= $user['created_at'] ?></td>
      <td>
        <a href="admin_users.php?delete=<?= $user['id'] ?>" 
           onclick="return confirm('Are you sure you want to delete this user?')" 
           class="delete-btn">Delete</a>
      </td>
    </tr>
  <?php endwhile; ?>
</table>
<?php else: ?><!--إذا لا يوجد مستخدمون-->
<p style="text-align:center;">🚫 No users found.</p>
<?php endif; ?>

</body>
</html>