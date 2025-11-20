<!-- يبدأ الجلسة (session_start) ويتأكد أن الأدمن مسجّل دخول.
عندما يُرسَل نموذج POST يقرأ الاسم والسعر وملف الصورة.
يحاول نقل الصورة من مجلد الـ tmp إلى images/ ثم يُدخِل سجل المنتج في جدول products (name, price, image).
بعد النجاح يعيد توجيه إلى صفحة admin_products.php.-->

<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $price = $_POST['price'];

    // رفع الصورة
    $imageName = $_FILES['image']['name'];
    $imageTmp  = $_FILES['image']['tmp_name'];
    $targetDir = "images/" . basename($imageName);

    if (move_uploaded_file($imageTmp, $targetDir)) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sds", $name, $price, $imageName);
        $stmt->execute();
        header("Location: admin_products.php");
        exit;
    } else {
        $error = "Error uploading image!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .form-box {
            background: #fff; padding: 25px; border-radius: 10px; 
            width: 400px; margin: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .form-box h2 { margin-bottom: 20px; color: #0c51b9; text-align: center; }
        .form-box input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 6px; }
        .form-box button {
            width: 100%; padding: 12px; background: #28a745; color: #fff;
            border: none; border-radius: 6px; cursor: pointer; font-size: 16px;
        }
        .form-box button:hover { background: #218838; }
        .error { color: red; text-align: center; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Add New Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <input type="file" name="image" accept="image/*" required>
            <button type="submit">Add Product</button>
        </form>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    </div>
</body>
</html>