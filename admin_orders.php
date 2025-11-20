<!-- هذه صفحة إدارة الطلبات لواجهة الأدمن. تقوم بـ:
التحقق أن الأدمن مسجّل دخول.
استقبال تحديث حالة طلب (POST) وتحديث جدول orders.
جلب كل الطلبات وعرضها بواجهة منظمة، مع جدول تفاصيل لكل طلب (من order_items).
توفر زر لفتح فاتورة الطلب في نافذة جديدة.-->

<?php
session_start();
require 'db.php';

// 🛡️ حماية: التحقق أن الأدمن مسجل دخول
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ تحديث حالة الطلب
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status   = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();
    header("Location: admin_orders.php");
    exit();
}

// ✅ جلب جميع الطلبات
$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Orders</title>
  <style>
    body {font-family: Tahoma; background:#f4f6f9; padding:20px;}
    h1 {text-align:center; margin-bottom:20px;}
    .order-box {
        background:#fff;
        border-radius:10px;
        padding:15px;
        margin-bottom:20px;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }
    .order-header {
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:10px;
    }
    table {width:100%; border-collapse: collapse; margin-top:10px;}
    th,td {border:1px solid #ccc; padding:8px; text-align:center;}
    th {background:#0c51b9; color:#fff;}
    .status-form select {
        padding:5px 8px;
        border-radius:6px;
    }
    .status-form button {
        padding:5px 10px;
        background:#0d6efd;
        color:#fff;
        border:none;
        border-radius:6px;
        cursor:pointer;
    }
    .status-form button:hover {background:#0b5ed7;}
    .back {display:inline-block; margin-bottom:15px; text-decoration:none; color:#0c51b9;}
    .back:hover {text-decoration:underline;}
  </style>
</head>
<body>

<h1>📦 Manage Orders</h1>
<a href="admin_dashboard.php" class="back">🏠 Back to Dashboard</a>

<?php if ($orders->num_rows > 0): ?>
  <?php while($order = $orders->fetch_assoc()): ?>
    <div class="order-box">
      <div class="order-header">
        <h3>Order #<?= $order['id'] ?> | <?= $order['created_at'] ?></h3>
        
        <!-- ✅ فورم تحديث حالة الطلب -->
        <form method="POST" class="status-form">
          <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
          <select name="status">
            <option value="Pending" <?= ($order['status']=="Pending")?"selected":"" ?>>Pending</option>
            <option value="Shipped" <?= ($order['status']=="Shipped")?"selected":"" ?>>Shipped</option>
            <option value="Completed" <?= ($order['status']=="Completed")?"selected":"" ?>>Completed</option>
          </select>
          <button type="submit" name="update_status">Update</button>
        </form>
      </div>

      <!-- ✅ بيانات العميل -->
      <p><strong>👤 Name:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
      <p><strong>📧 Email:</strong> <?= htmlspecialchars($order['customer_email']) ?></p>
      <p><strong>📱 Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
      <p><strong>🏠 Address:</strong> <?= nl2br(htmlspecialchars($order['address'])) ?></p>
      <p><strong>💳 Payment:</strong> <?= htmlspecialchars($order['payment']) ?></p>
      <p><strong>💰 Total:</strong> <?= number_format($order['total'], 2) ?> SAR</p>

      <!-- ✅ جدول المنتجات داخل الطلب -->
      <table>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Subtotal</th>
        </tr>
        <?php
        $order_id = $order['id'];
        $items = $conn->prepare("SELECT * FROM order_items WHERE order_id=?");
        $items->bind_param("i", $order_id);
        $items->execute();
        $res_items = $items->get_result();
        while($row = $res_items->fetch_assoc()):
        ?>
        <tr>
          <td><?= htmlspecialchars($row['product_name']) ?></td>
          <td><?= number_format($row['price'],2) ?> SAR</td>
          <td><?= $row['quantity'] ?></td>
          <td><?= number_format($row['subtotal'],2) ?> SAR</td>
        </tr><?php endwhile; ?>
      </table>

      <!-- ✅ زر طباعة الفاتورة -->
      <p style="text-align:right; margin-top:10px;">
        <a href="admin_invoice.php?order_id=<?= $order['id'] ?>" target="_blank" 
           style="background:#198754; color:#fff; padding:8px 14px; border-radius:6px; text-decoration:none;">
           🖨️ Print Invoice
        </a>
      </p>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <p style="text-align:center;">🚫 No orders found.</p><!-- اذا مافي طلبات-->
<?php endif; ?>

</body>
</html>