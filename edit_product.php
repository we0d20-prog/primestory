<!-- الصفحة تسمح للأدمن بتعديل بيانات منتج موجود في قاعدة البيانات: الاسم، السعر، الكمية (stock)، الوصف، وصورة المنتج.
التدفق العام:
التحقق من جلسة الأدمن.
لو GET?id=... موجودة → جلب بيانات المنتج لعرضها في النموذج.
لو أرسِل النموذج (POST) → معالجة الحقول، معالجة تحميل صورة جديدة إن وُجدت، حذف الصورة القديمة، وتحديث سجل المنتج في DB.
بعد النجاح → إعادة التوجيه إلى صفحة إدارة المنتجات.-->

<?php
if (session_status() == PHP_SESSION_NONE) session_start();
require 'db.php';

// التأكد من تسجيل دخول المشرف
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// جلب بيانات المنتج
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $product = $res->fetch_assoc();

    if (!$product) {
        die("Product not found!");
    }
}

// تحديث المنتج
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id       = (int)$_POST['id'];
    $name     = $_POST['name'];
    $price    = $_POST['price'];
    $stock    = $_POST['stock'];
    $desc     = $_POST['description'];

    $imageName = $product['image'];

    // إذا تم رفع صورة جديدة
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "images/";
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            // حذف الصورة القديمة
            if ($product['image'] && file_exists("images/" . $product['image'])) {
                unlink("images/" . $product['image']);
            }
        }
    }

    // تحديث قواعد البيانات
    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, stock=?, description=?, image=? WHERE id=?");
    $stmt->bind_param("sdissi", $name, $price, $stock, $desc, $imageName, $id);

    if ($stmt->execute()) {
        header("Location: admin_products.php");
        exit();
    } else {
        echo "Error updating product!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 600px;">
        <h3 class="mb-4 text-center">✏️ Edit Product</h3>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Price (SAR)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Current Image</label><br>
                <?php if ($product['image']): ?>
                    <img src="images/<?php echo $product['image']; ?>" alt="" width="100">
                <?php else: ?>
                    <p>No image uploaded</p>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Change Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">Update Product</button>
        </form>
    </div>
</div>

</body>
</html>