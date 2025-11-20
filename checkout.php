<!-- 
 الملف هو صفحة Checkout / الدفع التي:
تتأكد أن هناك سلة (تجي من $_SESSION['cart']) — وإلا تعيد توجيه المستخدم إلى صفحة السلة.
تحسب المجموع الفرعي ($total)، الضريبة (15%)، والإجمالي الكلّي.
تعرض نموذجًا يأخذ بيانات العميل (الاسم، الإيميل، الهاتف، العنوان، طريقة الدفع) ويرسله إلى confirm.php.
بجانب النموذج تعرض ملخّص الطلب (subtotal, tax, total).-->

<?php
session_start();
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
$tax = $total * 0.15;
$grandTotal = $total + $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <style>
        body {
            font-family: 'Tahoma', sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .checkout-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            display: flex;
            gap: 25px;
        }

        h2 {
            text-align: center;
            color: #222;
            margin-bottom: 20px;
        }

        /* شريط التقدم */
        .progressbar {
            display: flex;
            justify-content: space-between;
            counter-reset: step;
            margin: 30px auto;
            max-width: 900px;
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
        .progressbar li:first-child:after {
            content: none;
        }
        .progressbar li.active {
            color: #ffcc00;
        }
        .progressbar li.active:before {
            border-color: #ffcc00;
        }
        .progressbar li.active + li:after {
            background: #ffcc00;
        }

        /* النموذج */
        .form-section {
            flex: 2;
        }
        form label {
            display: block;
            margin: 12px 0 6px;
            font-weight: bold;
            color: #333;
        }
        form input, form textarea, form select {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 15px;
        }
        textarea {
            resize: none;
            height: 80px;
        }

        /* ملخص الطلب */
        .summary {
            flex: 1;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .summary h3 {
            margin-bottom: 15px;
            font-size: 20px;
            text-align: center;
        }
        .summary p {
            font-size: 16px;
            margin: 8px 0;
        }

        /* زر تأكيد */
        .confirm-btn {
            display: block;
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            background: #222;
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            border-radius: 6px;
            transition: all 0.3s;
            text-decoration: none;
        }
        .confirm-btn:hover {
            background: #ffcc00;
            color: #222;
            transform: scale(1.05);
        }

        /* للموبايل */
        @media (max-width: 768px) {
            .checkout-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<h2>Checkout</h2>

<!-- شريط التقدم --><ul class="progressbar">
    <li>Cart</li>
    <li class="active">Payment</li>
    <li>Order Confirmation</li>
</ul>

<div class="checkout-container">
    <!-- قسم البيانات -->
    <div class="form-section">
        <form action="confirm.php" method="post">
            <label>Full Name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Phone Number</label>
            <input type="tel" name="phone" required>

            <label>Address</label>
            <textarea name="address" required></textarea>

            <label>Payment Method</label>
            <select name="payment" required>
                <option value="cod">Cash on Delivery</option>
                <option value="bank">Bank Transfer</option>
            </select>

            <button type="submit" class="confirm-btn">Confirm Order ✅</button>
        </form>
    </div>

    <!-- قسم ملخص الطلب -->
    <div class="summary">
        <h3>Order Summary</h3>
        <p><strong>Subtotal:</strong> <?php echo number_format($total, 2); ?> SAR</p>
        <p><strong>Tax (15%):</strong> <?php echo number_format($tax, 2); ?> SAR</p>
        <p><strong>Total:</strong> <?php echo number_format($grandTotal, 2); ?> SAR</p>
    </div>
</div>

</body>
</html>