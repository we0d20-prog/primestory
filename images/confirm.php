<?php
session_start();

// التأكد أن السلة ليست فاضية
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

// حساب المجموع
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
$tax = $total * 0.15;
$grandTotal = $total + $tax;

// بعد التأكيد نفرغ السلة
$_SESSION['cart'] = [];
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تأكيد الطلب</title>
    <style>
        body {
            font-family: 'Tahoma', sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        h2 {
            color: #222;
            margin-top: 30px;
        }

        /* شريط التقدم */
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

        /* صندوق التأكيد */
        .confirmation-box {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        .checkmark {
            font-size: 60px;
            color: #4CAF50;
        }
        .summary {
            margin-top: 20px;
            font-size: 16px;
            text-align: right;
        }
        .summary p {
            margin: 6px 0;
        }

        /* زر العودة */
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
        .home-btn:hover {
            background: #ffcc00;
            color: #222;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<h2>تأكيد الطلب</h2>

<!-- شريط التقدم -->
<ul class="progressbar">
    <li>السلة</li>
    <li>الدفع</li>
    <li class="active">تأكيد الطلب</li>
</ul>

<!-- صندوق التأكيد -->
<div class="confirmation-box">
    <div class="checkmark">✔️</div>
    <h3>تم استلام طلبك بنجاح 🎉</h3>
    <p>شكراً لتسوقك معنا، سنقوم بالتواصل معك قريباً.</p>

    <!-- ملخص الطلب -->
    <div class="summary">
        <p><strong>المجموع:</strong> <?php echo number_format($total, 2); ?> ر.س</p>
        <p><strong>الضريبة (15%):</strong> <?php echo number_format($tax, 2); ?> ر.س</p>
        <p><strong>الإجمالي:</strong> <?php echo number_format($grandTotal, 2); ?> ر.س</p>
    </div>

    <a href="index.php" class="home-btn">العودة للصفحة الرئيسية 🛒</a>
</div>

</body>
</html>