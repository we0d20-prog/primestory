<!-- الصفحة تعرض كل المنتجات من جدول products في قاعدة البيانات، يُمكن المستخدم من:
مشاهدة المنتجات في بطاقات (cards).
فتح نافذة منبثقة (modal) لعرض تفاصيل المنتج.
إضافة منتج إلى العربة (cart) عن طريق طلب AJAX إلى add_to_cart.php.
يظهر عدّاد السلة في الشريط (badge) مستنداً على محتوى الجلسة $_SESSION['cart'].-->



<?php
session_start();
include("db.php");

// Fetch products from database
$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <title>PrimeStore</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      overflow-x: hidden;
    }
    .navbar {
      background: linear-gradient(90deg, #003973, #E5E5BE);
      box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    }
    .navbar-brand, .nav-link {
      color: #fff !important;
      font-weight: 600;
    }
    .nav-link:hover {
      color: #ffd43b !important;
    }
    .hero {
      background: linear-gradient(135deg, #0048ff, #00b3ff);
      min-height: 60vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: #fff;
    }
    .btn-cta {
      font-size: 1.2rem;
      padding: 12px 30px;
      background: #ffc107;
      border: none;
      border-radius: 8px;
      color: #000;
      font-weight: bold;
      transition: all 0.3s;
    }
    .btn-cta:hover { background: #e0a800; transform: scale(1.05); }
    .product-card {
      transition: all 0.3s ease;
      border: none;
      border-radius: 10px;
    }
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .product-card img {
      height: 200px;
      object-fit: contain;
      padding: 10px;
    }
    .why-choose-us {
      background: #ffffff;
      padding: 60px 0;
    }
    .why-box {
      text-align: center;
      background: #f1f5ff;
      border-radius: 12px;
      padding: 30px 20px;
      transition: all 0.3s ease;
    }
    .why-box:hover {
      background: #eaf1ff;
      transform: translateY(-5px);
      box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    }
    .why-box i {
      font-size: 40px;
      color: #0048ff;
      margin-bottom: 15px;
    }
    .reviews {
      background: linear-gradient(90deg, #003973, #E5E5BE);
      color: #fff;
      padding: 60px 0;
    }
    .review-card {
      background: rgba(255, 255, 255, 0.15);
      border-radius: 12px;
      padding: 25px;
      backdrop-filter: blur(6px);
      transition: transform 0.3s ease;
    }
    .review-card:hover { transform: translateY(-5px); }
    footer {
      background: #0c51b9;
      color: white;
      padding: 25px 0;
      text-align: center;
      margin-top: 40px;
    }
    footer a { color: #ffc107; text-decoration: none; margin: 0 5px; }
    footer a:hover { text-decoration: underline; }
    .fadezoom-modal .modal-dialog {
      transform: scale(0.8);
      opacity: 0;
      transition: all 0.4s ease;
    }
    .fadezoom-modal.show .modal-dialog {
      transform: scale(1);
      opacity: 1;
    }
  </style>
</head>
<body>

<!-- شريط التنقل (Navbar) -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <?php if (file_exists("images/logo.png")): ?>
        <img src="images/logo.png" alt="PrimeStore Logo" width="40" height="40" class="me-2">
      <?php endif; ?>
      PrimeStore
    </a>
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="cart.php">
            🛒 Cart
            <span id="cart-count" class="badge bg-warning text-dark">
              <?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0; ?>
            </span>
          </a>
        </li><li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="orders.php">My Orders</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- قسم الهيرو (Hero) -->
<section class="hero">
  <div class="hero-content">
    <h1>Welcome to PrimeStore</h1>
    <p>Discover the latest products at the best prices</p>
    <a href="#products" class="btn btn-cta">🚀 Start Shopping Now</a>
  </div>
</section>

<!-- عرض المنتجات (loop) -->
<div class="container my-5" id="products">
  <h2 class="text-center mb-4 fw-bold">Our Products</h2>
  <div class="row g-4">
    <?php while($row = $result->fetch_assoc()): ?>
      <div class="col-md-3 col-sm-6">
        <div class="card product-card shadow-sm">
          <img src="<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['name']; ?>">
          <div class="card-body text-center">
            <h5 class="card-title"><?php echo $row['name']; ?></h5>
            <p class="card-text text-success fw-bold"><?php echo $row['price']; ?> SAR</p>
            <button 
              class="btn btn-primary desc-btn" 
              data-bs-toggle="modal" 
              data-bs-target="#productModal"
              data-id="<?php echo $row['id']; ?>"
              data-img="<?php echo $row['image']; ?>"
              data-name="<?php echo $row['name']; ?>"
              data-price="<?php echo $row['price']; ?>"
              data-desc="<?php echo htmlspecialchars($row['description'] ?? ''); ?>"
            >
              👁 View Details
            </button>
            <a href="javascript:void(0);" class="btn btn-success add-to-cart mt-2 w-100" data-id="<?php echo $row['id']; ?>">
              🛒 Add to Cart
            </a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- نافذة المنتج (Modal) -->
<div class="modal fadezoom-modal" id="productModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Product Title</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="modalImage" class="img-fluid mb-3" style="max-height:200px; object-fit:contain;">
        <p id="modalPrice" class="fw-bold text-success"></p>
        <p id="modalDesc" class="text-muted"></p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a href="javascript:void(0);" id="modalAddToCart" class="btn btn-success">🛒 Add to Cart</a>
      </div>
    </div>
  </div>
</div>

<!-- ===== Why Choose Us ===== -->
<section class="why-choose-us">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold text-primary">Why Choose PrimeStore?</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="why-box">
          <i class="bi bi-box-seam"></i>
          <h5 class="fw-bold">High Quality Products</h5>
          <p>We provide only the best quality and 100% genuine products for our customers.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="why-box">
          <i class="bi bi-cash-coin"></i>
          <h5 class="fw-bold">Affordable Prices</h5>
          <p>Get your favorite items at unbeatable prices with exclusive discounts.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="why-box">
          <i class="bi bi-truck"></i>
          <h5 class="fw-bold">Fast Delivery</h5>
          <p>Enjoy fast and reliable delivery to your doorstep across all regions.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== Customer Reviews ===== -->
<section class="reviews">
  <div class="container"><h2 class="text-center mb-5 fw-bold text-white">What Our Customers Say</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="review-card">
          <p>“Amazing experience! The product arrived quickly and exactly as described.”</p>
          <h6 class="mt-3">⭐️⭐️⭐️⭐️⭐️ - Sarah A.</h6>
        </div>
      </div>
      <div class="col-md-4">
        <div class="review-card">
          <p>“PrimeStore is my go-to shop! Great prices and professional service.”</p>
          <h6 class="mt-3">⭐️⭐️⭐️⭐️⭐️ - Ahmed R.</h6>
        </div>
      </div>
      <div class="col-md-4">
        <div class="review-card">
          <p>“Excellent customer support and quality products. Highly recommend!”</p>
          <h6 class="mt-3">⭐️⭐️⭐️⭐️⭐️ - Lina M.</h6>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== Footer ===== -->
<footer>
  <p>© 2025 PrimeStore - All Rights Reserved</p>
  <p>Follow us: <a href="#">Facebook</a> | <a href="#">Instagram</a></p>
</footer>

<!-- ===== Scripts ===== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on("click", ".add-to-cart", function(){
  var productId = $(this).data("id");
  $.ajax({
    url: "add_to_cart.php",
    type: "POST",
    data: { id: productId },
    success: function(response){
      $("#cart-count").text(response);
    }
  });
});

$(document).on("click", ".desc-btn", function(){
  var img = $(this).data("img");
  var name = $(this).data("name");
  var price = $(this).data("price");
  var desc = $(this).data("desc") || "No description available for this product.";
  var id   = $(this).data("id");

  $("#modalImage").attr("src", img);
  $("#productModal .modal-title").text(name);
  $("#modalPrice").text(price + " SAR");
  $("#modalDesc").text(desc);
  $("#modalAddToCart").data("id", id);
});

$(document).on("click", "#modalAddToCart", function(){
  var productId = $(this).data("id");
  $.ajax({
    url: "add_to_cart.php",
    type: "POST",
    data: { id: productId },
    success: function(response){
      $("#cart-count").text(response);
    }
  });
});
</script>
</body>
</html>