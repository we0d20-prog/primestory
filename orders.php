<!-- هذه الصفحة تعرض طلبات المستخدم الحالي (صفحة "My Orders").
الوظائف الأساسية:
التحقق من أن المستخدم مسجّل دخول ($_SESSION['user_id']).
جلب كل الطلبات الخاصة بالمستخدم من جدول orders.
لكل طلب:
 عرض بيانات العميل، حالة الطلب، جدول بالعناصر (order_items) مع صورة كل منتج (من جدول products)
 ، وإجمالي الطلب، ورابط لعرض/طباعة الفاتورة.-->

<?php
session_start();
require 'db.php';

// ✅ التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ✅ جلب الطلبات الخاصة بالمستخدم الحالي
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders - PrimeStore</title>
  <style>
    body {
        font-family: 'Segoe UI', Tahoma, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 20px;
        color: #333;
    }
    h2 {
        text-align: center;
        color: #222;
        font-size: 28px;
        margin-bottom: 30px;
    }
    .orders-container {
        max-width: 950px;
        margin: auto;
    }
    .order-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transition: 0.3s;
    }
    .order-card:hover {
        transform: translateY(-4px);
    }
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #eee;
        padding-bottom: 8px;
        margin-bottom: 15px;
    }
    .order-header h3 {
        margin: 0;
        color: #007bff;
        font-size: 18px;
    }
    .status {
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: bold;
        color: #fff;
    }
    .pending { background: #ffc107; }
    .shipped { background: #0d6efd; }
    .completed { background: #28a745; }

    .info p {
        margin: 5px 0;
        font-size: 14px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        font-size: 14px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
        vertical-align: middle;
    }
    th {
        background: #f8f8f8;
    }
    .product-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .product-info img {
        width: 60px;
        height: 60px;
        border-radius: 6px;
        object-fit: cover;
        border: 1px solid #ccc;
    }
    .total {
        text-align: right;
        margin-top: 10px;
        font-weight: bold;
        color: #000;
    }
    .actions {
        margin-top: 15px;
        text-align: right;
    }
    .btn {
        background: #007bff;
        color: #fff;
        padding: 8px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        margin-left: 8px;
        transition: 0.2s;
        display: inline-block;
    }
    .btn:hover {
        background: #0056b3;
    }
    .btn-pdf {
        background: #28a745;
    }
    .btn-pdf:hover {
        background: #1e7e34;
    }
    .empty {
        text-align: center;
        color: #777;
        font-size: 16px;
        margin-top: 60px;
    }
    @media (max-width: 768px) {
        body { padding: 10px; }
        table, th, td { font-size: 12px; }
        .product-info img { width: 45px; height: 45px; }
    }
  </style>
</head>
<body>

<h2>📦 My Orders</h2>

<div class="orders-container">
<?php if ($orders->num_rows > 0): ?>
  <?php while($order = $orders->fetch_assoc()): ?>
    <div class="order-card">
      <div class="order-header">
        <h3>🧾 Order #<?= $order['id']; ?> | <?= $order['created_at']; ?></h3>
        <?php
          $status = strtolower($order['status']);
          $statusClass = "pending";
          $statusText = "🕓 Pending";
          if ($status === "shipped") {$statusClass = "shipped"; $statusText = "🚚 Shipped";}
          if ($status === "completed") {$statusClass = "completed"; $statusText = "✅ Completed";}
        ?>
        <span class="status <?= $statusClass; ?>"><?= $statusText; ?></span>
      </div>

      <div class="info">
        <p><strong>👤 Name:</strong> <?= htmlspecialchars($order['customer_name']); ?></p><p><strong>📧 Email:</strong> <?= htmlspecialchars($order['customer_email']); ?></p>
        <p><strong>📱 Phone:</strong> <?= htmlspecialchars($order['phone']); ?></p>
        <p><strong>🏠 Address:</strong> <?= nl2br(htmlspecialchars($order['address'])); ?></p>
        <p><strong>💳 Payment:</strong> <?= htmlspecialchars($order['payment']); ?></p>
      </div>

      <table>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Subtotal</th>
        </tr>
        <?php
        //عرض بيانات الطلب
          $order_id = $order['id'];
          $items = $conn->prepare("SELECT * FROM order_items WHERE order_id=?");
          $items->bind_param("i", $order_id);
          $items->execute();
          $res_items = $items->get_result();
          while($row = $res_items->fetch_assoc()):
              // جلب الصورة من جدول المنتجات
              $prod_stmt = $conn->prepare("SELECT image FROM products WHERE name=? LIMIT 1");
              $prod_stmt->bind_param("s", $row['product_name']);
              $prod_stmt->execute();
              $prod_img_res = $prod_stmt->get_result()->fetch_assoc();
              $image = $prod_img_res ? $prod_img_res['image'] : 'images/no-image.png';
        ?>
        <tr>
          <td>
            <div class="product-info">
              <img src="<?= htmlspecialchars($image); ?>" alt="Product">
              <?= htmlspecialchars($row['product_name']); ?>
            </div>
          </td>
          <td><?= number_format($row['price'],2); ?> SAR</td>
          <td><?= $row['quantity']; ?></td>
          <td><?= number_format($row['subtotal'],2); ?> SAR</td>
        </tr>
        <?php endwhile; ?>
      </table>

      <p class="total">💰 Total: <?= number_format($order['total'], 2); ?> SAR</p>

      <div class="actions">
        <a href="admin_invoice.php?order_id=<?= $order['id']; ?>" class="btn">🧾 View Invoice</a>
      </div>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <p class="empty">🚫 You have no orders yet.</p>
<?php endif; ?>
</div>

</body>
</html> 