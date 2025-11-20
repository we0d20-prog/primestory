<!-- الصفحة هي لوحة إدارة المنتجات (admin_products.php) وتقوم بـ:
التحقق أن المشرف (admin) مسجّل دخول.
دعم حذف منتج عبر رابط ?delete=ID.
جلب كل المنتجات من جدول products وعرضها في جدول مع أزرار تعديل وحذف.
زر لإضافة منتج جديد.-->

<?php
session_start();
require 'db.php';

// 🛡️ حماية: لازم الأدمن مسجل دخول
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ حذف منتج
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_products.php");
    exit();
}

// ✅ جلب المنتجات
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Products</title>
  <style>
    body {font-family: Tahoma; background:#f4f6f9; padding:20px;}
    h1 {text-align:center; margin-bottom:20px;}
    .actions {text-align:center; margin-bottom:20px;}
    .btn {
        display:inline-block;
        padding:8px 14px;
        border-radius:6px;
        text-decoration:none;
        font-weight:bold;
        margin:5px;
    }
    .btn-add {background:#28a745; color:#fff;}
    .btn-add:hover {background:#218838;}
    .btn-edit {background:#0d6efd; color:#fff;}
    .btn-edit:hover {background:#0b5ed7;}
    .btn-delete {background:#dc3545; color:#fff;}
    .btn-delete:hover {background:#b02a37;}
    table {width:100%; border-collapse: collapse; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1);}
    th,td {border:1px solid #ccc; padding:10px; text-align:center;}
    th {background:#0c51b9; color:#fff;}
    img {max-width:60px; border-radius:6px;}
    .back {display:inline-block; margin-bottom:15px; text-decoration:none; color:#0c51b9;}
    .back:hover {text-decoration:underline;}
  </style>
</head>
<body>

<h1>🛒 Manage Products</h1>
<a href="admin_dashboard.php" class="back">🏠 Back to Dashboard</a>

<div class="actions"><!--زر إضافة منتج جديد-->
  <a href="admin_add_product.php" class="btn btn-add">➕ Add New Product</a>
</div>

<?php if ($products->num_rows > 0): ?><!--📋 جدول عرض المنتجات-->
<table>
  <tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Price (ر.س)</th>
    <th>Stock</th>
    <th>Action</th>
  </tr>
  <?php while($product = $products->fetch_assoc()): ?><!--تكرار الصفوف لكل منتج-->
    <tr>
      <td><?= $product['id'] ?></td>
      <td>
        <?php if (!empty($product['image'])): ?>
          <img src="<?= htmlspecialchars($product['image']) ?>" alt="product">
        <?php else: ?>
          🚫 No Image
        <?php endif; ?>
      </td>
      <td><?= htmlspecialchars($product['name']) ?></td>
      <td><?= number_format($product['price'],2) ?></td>
      <td><?= isset($product['stock']) ? $product['stock'] : 0 ?></td>
      <td><!--أزرار التحكم بكل منتج-->
        <a href="admin_edit_product.php?id=<?= $product['id'] ?>" class="btn btn-edit">✏️ Edit</a>
        <a href="admin_products.php?delete=<?= $product['id'] ?>" 
           onclick="return confirm('Are you sure you want to delete this product?')" 
           class="btn btn-delete">🗑️ Delete</a>
      </td>
    </tr>
  <?php endwhile; ?>
</table>
<?php else: ?><!--في حال لا توجد منتجات-->
<p style="text-align:center;">🚫 No products found.</p>
<?php endif; ?>

</body>
</html>