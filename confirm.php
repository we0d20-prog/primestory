<!--
هذه الصفحة (confirm.php أو صفحة تأكيد الطلب) تأخذ سلة الشراء من الجلسة 
($_SESSION['cart']) وتحسب الإجمالي والضريبة، ثم تخزن سجلّ الطلب في جدول orders
، وتضيف سطور الطلب في order_items،
 ثم تفرغ السلة وتعرض صفحة تأكيد للمستخدم
 -->

<?php
session_start();
require 'db.php';

// التأكد أن المستخدم مسجّل دخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // ← ناخذ رقم المستخدم من الجلسة

// التأكد أن السلة غير فارغة
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

// حساب الإجمالي
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
$tax = $total * 0.15;
$grandTotal = $total + $tax;

// بيانات العميل من checkout.php
$name    = $_POST['name'] ?? 'Guest';
$email   = $_POST['email'] ?? '';
$phone   = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$payment = $_POST['payment'] ?? '';

// ✅ تخزين الطلب في جدول orders مع user_id
$stmt = $conn->prepare("
    INSERT INTO orders (user_id, customer_name, customer_email, phone, address, payment, total, status) 
    VALUES (?,?,?,?,?,?,?, 'Processing')
");
$stmt->bind_param("isssssd", $user_id, $name, $email, $phone, $address, $payment, $grandTotal);
$stmt->execute();
$order_id = $stmt->insert_id;

// إدخال تفاصيل المنتجات
foreach ($_SESSION['cart'] as $item) {
    $subtotal = $item['price'] * $item['quantity'];
    $stmt2 = $conn->prepare("
        INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal) 
        VALUES (?,?,?,?,?,?)
    ");
    $stmt2->bind_param(
        "iisdid", 
        $order_id, 
        $item['id'], 
        $item['name'], 
        $item['price'], 
        $item['quantity'], 
        $subtotal
    );
    $stmt2->execute();
}

// بعد التأكيد نفرغ السلة
$_SESSION['cart'] = [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: 'Tahoma', sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        h2 {color: #222; margin-top: 30px;}
        .progressbar {
            display: flex;
            justify-content: space-between;
            counter-reset: step;
            margin: 30px auto;
            max-width: 900px;
            padding: 0;
        }
        .progressbar li {
            list-style-type: none;
            text-align: center;
            position: relative;
            flex: 1;
            font-size: 14px;
            color: #999;
        }
        .progressbar li:before {
            content: counter(step);
            counter-increment: step;
            width: 30px;
            height: 30px;
            line-height: 30px;
            border: 2px solid #ccc;
            display: block;
            text-align: center;
            margin: 0 auto 10px;
            border-radius: 50%;
            background: white;
        }
        .progressbar li:after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            background: #ccc;
            top: 15px;
            left: -50%;
            z-index: -1;
        }
        .progressbar li:first-child:after {content: none;}
        .progressbar li.active {color: #ffcc00;}
        .progressbar li.active:before {border-color: #ffcc00;}
        .progressbar li.active + li:after {background: #ffcc00;}
        .confirmation-box {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        .checkmark {font-size: 60px; color: #4CAF50;}
        .summary {margin-top: 20px; font-size: 16px; text-align: right;}
        .summary p {margin: 6px 0;}
        .home-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 25px;
            background: #222;
            color: #fff;
            font-size: 17px;
            font-weight: bold;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .home-btn:hover {background: #ffcc00;
            color: #222;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<h2>Order Confirmation</h2>

<ul class="progressbar">
    <li>Cart</li>
    <li>Payment</li>
    <li class="active">Order Confirmation</li>
</ul>

<div class="confirmation-box">
    <div class="checkmark">✔️</div>
    <h3>Your order has been received successfully 🎉</h3>
    <p>Thank you for shopping with us, we will contact you soon.</p>

    <div class="summary">
        <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
        <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($address)); ?></p>
        <p><strong>Payment:</strong> <?php echo htmlspecialchars($payment); ?></p>
        <hr>
        <p><strong>Subtotal:</strong> <?php echo number_format($total, 2); ?> SAR</p>
        <p><strong>Tax (15%):</strong> <?php echo number_format($tax, 2); ?> SAR</p>
        <p><strong>Total:</strong> <?php echo number_format($grandTotal, 2); ?> SAR</p>
    </div>

    <a href="index.php" class="home-btn">Back to Home 🛒</a>
</div>

</body>
</html>