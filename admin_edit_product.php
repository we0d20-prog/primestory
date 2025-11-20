<!-- هذه الصفحة تسمح لأدمن مسجّل الدخول بتعديل بيانات منتج محدّد (الاسم، السعر، المخزون، والصورة).
التدفق العام:
حماية الصفحة: التأكد أن الأدمن مسجّل دخول.
جلب بيانات المنتج من قاعدة البيانات حسب id في الـ GET.
إظهار نموذج يحتوي قيم المنتج الحالية.
عند إرسال النموذج (POST) — معالجة البيانات، رفع صورة جديدة إن وُجدت، ثم تحديث سجل المنتج في جدول products.
عند نجاح التحديث يعيد التوجيه إلى صفحة إدارة المنتجات.-->

<?php
session_start();
require 'db.php';

// 🛡️ حماية
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ جلب المنتج حسب ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin_products.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: admin_products.php");
    exit();
}

$product = $result->fetch_assoc();
$message = "";

// ✅ تحديث المنتج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = $product['image']; // الصورة القديمة

    // ✅ لو رفع صورة جديدة
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }
        $filename = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = $targetFile;
        } else {
            $message = "⚠️ Failed to upload image.";
        }
    }

    //يتحقق من صحة المدخلات الأساسية (الاسم غير فارغ، السعر أكبر من 0، المخزون ≥ 0).
//يجهز استعلام UPDATE ويُنفّذه. عند النجاح يعيد التوجيه وإلا يعرض رسالة خطأ.
    if (!empty($name) && $price > 0 && $stock >= 0) {
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, stock=?, image=? WHERE id=?");
        $stmt->bind_param("sdisi", $name, $price, $stock, $image, $id);

        if ($stmt->execute()) {
            header("Location: admin_products.php");
            exit();
        } else {
            $message = "❌ Error while updating product.";
        }
    } else {
        $message = "⚠️ Please fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Product</title>
  <style>
    body {font-family: Tahoma; background:#f4f6f9; padding:20px;}
    h1 {text-align:center; margin-bottom:20px;}
    form {
      max-width:500px; margin:0 auto; background:#fff;
      padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }
    label {display:block; margin:10px 0 5px;}
    input {
      width:100%; padding:10px; margin-bottom:15px;
      border:1px solid #ccc; border-radius:6px;
    }
    img {max-width:80px; display:block; margin-bottom:10px;}
    .btn {
      background:#0d6efd; color:#fff; padding:10px 15px;
      border:none; border-radius:6px; cursor:pointer;
    }
    .btn:hover {background:#0b5ed7;}
    .msg {text-align:center; margin-bottom:15px;}
    .back {display:inline-block; margin-bottom:15px; text-decoration:none; color:#0c51b9;}
  </style>
</head>
<body>

<h1>✏️ Edit Product</h1>
<a href="admin_products.php" class="back">⬅️ Back to Products</a>

<?php if($message): ?>
  <p class="msg"><?= $message ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
  <label>Product Name</label>
  <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

  <label>Price (ر.س)</label>
  <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>

  <label>Stock</label>
  <input type="number" name="stock" value="<?= $product['stock'] ?>" required>

  <label>Current Image</label>
  <?php if (!empty($product['image'])): ?>
    <img src="<?= htmlspecialchars($product['image']) ?>" alt="product">
  <?php else: ?>
    <p>🚫 No Image</p>
  <?php endif; ?>

  <label>Change Image</label>
  <input type="file" name="image" accept="image/*">

  <button type="submit" class="btn">Update Product</button>
</form>

</body>
</html>