<!-- 
 الصفحة تعرض سلة التسوّق المخزّنة في الجلسة ($_SESSION['cart'])،
  تحسب المجاميع والضريبة (15%)،
  وتسمح للمستخدم بإزالة صنف واحد من السلة. الواجهة مصمّمة بشكل جيد مع CSS جاهز للهواتف،
   والبيانات الأساسية تُعرض بأمان إلى حدّ ما (htmlspecialchars مستخدمة)-->

<?php
session_start();

// إذا مافي منتجات
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// إزالة منتج
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $remove_id) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // إعادة ترتيب الفهرس
            $message = "🗑️ Product removed from cart.";
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <style>
        body {
            font-family: 'Tahoma', sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .cart-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .cart-container h2 {
            font-size: 28px;
            margin-bottom: 25px;
            color: #222;
            text-align: center;
            font-weight: bold;
        }

        .progressbar {
            display: flex;
            justify-content: space-between;
            counter-reset: step;
            margin: 30px 0;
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

        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .cart-table th, .cart-table td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        .cart-table th {
            background: #ffcc00;
            color: #222;
            font-size: 16px;
        }
        .cart-table td {
            font-size: 15px;
        }
        .cart-table img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .remove-btn {
            background: #e63946;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .remove-btn:hover {
            background: #c1121f;
        }

        .summary {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            text-align: center;
        }
        .summary h3 {
            margin-bottom: 20px;
            font-size: 22px;
            color: #222;
        }
        .summary p {
            font-size: 18px;
            margin: 10px 0;
        }
        .checkout-btn {
            display: inline-block;
            padding: 12px 30px;
            background: #222;
            color: #fff;
            font-weight: bold;text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s;
            margin-top: 15px;
        }
        .checkout-btn:hover {
            background: #ffcc00;
            color: #222;
            transform: scale(1.05);
        }

        .message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
            animation: fadeOut 3s forwards;
        }
        @keyframes fadeOut {
            0% { opacity: 1; }
            80% { opacity: 1; }
            100% { opacity: 0; display: none; }
        }

        @media (max-width: 768px) {
            .cart-table th, .cart-table td {
                font-size: 13px;
                padding: 8px;
            }
            .cart-table img {
                width: 60px;
                height: 60px;
            }
            .checkout-btn {
                width: 100%;
                padding: 14px;
            }
        }
    </style>
</head>
<body>

<div class="cart-container">
    <h2>🛒 Shopping Cart</h2>

    <ul class="progressbar">
        <li class="active">Cart</li>
        <li>Checkout</li>
        <li>Order Confirmation</li>
    </ul>

    <?php if (!empty($message)): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['cart'])): ?>
        <table class="cart-table">
            <tr>
                <th>Product</th>
                <th>Image</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Remove</th>
            </tr>
            <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $item): 
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;

                // هنا استخدم القيمة كما هي من قاعدة البيانات
                $imagePath = ltrim($item['image'], '/\\');
            ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td><img src="<?php echo htmlspecialchars($imagePath); ?>" alt="Product Image"></td>
                <td><?php echo number_format($item['price'], 2); ?> SAR</td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo number_format($subtotal, 2); ?> SAR</td>
                <td>
                    <a href="?remove=<?php echo $item['id']; ?>">
                        <button class="remove-btn">🗑️ Remove</button>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div class="summary">
            <h3>Order Summary</h3>
            <p><strong>Subtotal:</strong> <?php echo number_format($total, 2); ?> SAR</p>
            <p><strong>Tax (15%):</strong> <?php echo number_format($total * 0.15, 2); ?> SAR</p>
            <p><strong>Total:</strong> <?php echo number_format($total * 1.15, 2); ?> SAR</p>
            <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
        </div>

    <?php else: ?>
        <p style="text-align:center;">🚫 Your cart is empty.</p>
    <?php endif; ?>
</div>

</body>
</html>