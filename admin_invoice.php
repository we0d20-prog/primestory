<!--الصفحة تعرض فاتورة لطلب واحد (order_id) — 
تُظهر بيانات العميل،
 عناصر الطلب (اسم المنتج، السعر، الكمية، الفرعية)، والمجموع مع ضريبة 15%، وتوفر زر للطباعة عبر window.print(). -->

<?php
session_start();
require 'db.php';

// 🛡️ التحقق من صلاحية الأدمن
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ التأكد من وجود رقم الطلب
if (!isset($_GET['order_id'])) {
    die("Invalid request.");
}
$order_id = intval($_GET['order_id']);

// ✅ جلب بيانات الطلب
$stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Order not found.");
}

// ✅ جلب المنتجات
$items = $conn->prepare("SELECT * FROM order_items WHERE order_id=?");
$items->bind_param("i", $order_id);
$items->execute();
$res_items = $items->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Invoice #<?= $order['id'] ?></title>
<style>
body {
    font-family: "Segoe UI", Tahoma, sans-serif;
    padding: 40px;
    background: #f9f9f9;
    color: #333;
}
.container {
    max-width: 800px;
    background: #fff;
    margin: auto;
    padding: 30px 40px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
.header {
    text-align: center;
    border-bottom: 2px solid #0d6efd;
    padding-bottom: 15px;
    margin-bottom: 30px;
}
.header img {
    width: 100px;
    margin-bottom: 8px;
}
h1 {
    margin: 0;
    color: #0d6efd;
    font-size: 24px;
}
.info p {
    margin: 6px 0;
    font-size: 14px;
}
.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
.table th, .table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
    font-size: 14px;
}
.table th {
    background-color: #f2f2f2;
}
.total-section {
    margin-top: 25px;
    font-size: 15px;
    text-align: right;
}
.total-section p {
    margin: 3px 0;
}
.status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 8px;
    font-weight: bold;
    font-size: 13px;
    color: #fff;
}
.status.paid {background: #28a745;}
.status.pending {background: #ffc107; color: #000;}
.status.cancelled {background: #dc3545;}
.print-btn {
    display: block;
    margin: 30px auto 0;
    background: #0d6efd;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 15px;
    text-decoration: none;
    text-align: center;
}
.print-btn:hover {background: #0b5ed7;}
.footer {
    text-align: center;
    margin-top: 40px;
    font-size: 13px;
    color: #777;
    border-top: 1px dashed #ccc;
    padding-top: 10px;
}
@media print {
    .print-btn {display: none;}
    body {background: #fff;}
    .container {box-shadow: none; border: none;}
}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <img src="images/logo.png" alt="Logo">
        <h1>Invoice #<?= $order['id'] ?></h1>
        <p><span class="status <?= strtolower($order['status']) ?>"><?= ucfirst($order['status']) ?></span></p>
    </div>

    <div class="info">
        <p><strong>Date:</strong> <?= $order['created_at'] ?></p>
        <p><strong>Name:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($order['customer_email']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
        <p><strong>Address:</strong> <?= nl2br(htmlspecialchars($order['address'])) ?></p>
        <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment']) ?></p>
    </div>

    <table class="table">
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>Unit Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
        <?php 
        $i = 1;
        while ($row = $res_items->fetch_assoc()): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['product_name']) ?></td>
            <td><?= number_format($row['price'], 2) ?> SAR</td>
            <td><?= $row['quantity'] ?></td>
            <td><?= number_format($row['subtotal'], 2) ?> SAR</td>
        </tr>
        <?php endwhile; ?>
    </table><div class="total-section">
        <p><strong>Subtotal:</strong> <?= number_format($order['total'], 2) ?> SAR</p>
        <p><strong>VAT (15%):</strong> <?= number_format($order['total'] * 0.15, 2) ?> SAR</p>
        <p><strong>Grand Total:</strong> <?= number_format($order['total'] * 1.15, 2) ?> SAR</p>
    </div>

    <a href="#" class="print-btn" onclick="window.print()">🖨️ Print Invoice</a>

    <div class="footer">
        <p>Thank you for shopping with <strong>PrimeStore</strong> 🛍️</p>
        <p>For support: support@primestore.com</p>
    </div>
</div>
</body>
</html>