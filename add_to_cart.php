<!-- يبدأ جلسة المستخدم (session_start()).
يتأكد أن $_SESSION['cart'] موجودة وإلا ينشئها كمصفوفة فارغة.
يقرأ id المنتج المرسل عبر POST (حوّله إلى عدد صحيح).
إذا كان id غير صالح (<= 0) يرجع عدد عناصر السلة الحالية فقط ثم ينهي التنفيذ.
يقرأ بيانات المنتج من قاعدة البيانات (id, name, price, image) باستخدام prepared statement.
يجهّز مسار الصورة (يضيف images/ إذا لم يكن موجودًا).
يبحث داخل $_SESSION['cart'] إن كان المنتج موجودًا مسبقًا:
إذا وُجد: يزيد quantity بمقدار 1.
إذا لم يوجد: يضيف عنصر جديد إلى السلة مع الحقول id, name, price, quantity, image.
في النهاية يرجع (يطبع) مجموع الكميات في السلة — وهو ما يستخدمه الـ frontend لتحديث عدّاد السلة.-->


<?php
session_start();
require 'db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    // رجّع عدد العناصر الحالي فقط
    echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
    exit;
}

// جلب المنتج من قاعدة البيانات
$stmt = $conn->prepare("SELECT id, name, price, image FROM products WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {
    // نضمن أن مسار الصورة يتخزن صحيح
    $imagePath = $row['image'];

    // لو المسار ما يبدأ بـ images/ نضيفه
    if (strpos($imagePath, 'images/') !== 0) {
        $imagePath = 'images/' . $imagePath;
    }

    // هل المنتج موجود مسبقاً في السلة؟
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $row['id']) {
            $item['quantity'] += 1;
            $found = true;
            break;
        }
    }
    unset($item);

    // إذا غير موجود: أضفه بكل الحقول (ومنها image)
    if (!$found) {
        $_SESSION['cart'][] = [
            'id'       => (int)$row['id'],
            'name'     => $row['name'],
            'price'    => (float)$row['price'],
            'quantity' => 1,
            'image'    => $imagePath
        ];
    }
}

// رجّع عدد العناصر لتحديث عدّاد السلة في الهيدر
echo array_sum(array_column($_SESSION['cart'], 'quantity'));