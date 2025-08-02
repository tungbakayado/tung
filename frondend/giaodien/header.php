<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
} 
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BpPhone - Trang Chủ</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../../css/style.css">
  <script src="../../js/script.js"></script>
</head>
<body>

  <!-- ==== HEADER ==== -->
  <div class="header">
    <a href="../../frondend/index/index.php" class="logo">BpPhone</a>
    <form action="search.php" method="get" class="search-bar">
      <input type="text" name="keyword" placeholder="Bạn cần tìm gì?">
      <button type="submit"><i class="fas fa-search"></i></button>
    </form>

    <div class="actions">
      <a href="../../frondend/index/about.php"><i class="fas fa-exclamation-circle"></i> Về chúng tôi</a>
      <span><i class="fas fa-phone"></i> 1800.2097</span>
      <a href="../../frondend/index/donhang.php"><i class="fas fa-truck"></i> Đơn hàng</a>
      <a href="../../frondend/index/cart.php"><i class="fas fa-shopping-cart"></i> Giỏ hàng</a>

      <?php if (isset($_SESSION['user_username'])): ?>
  <span>
    <i class="fas fa-user"></i> 
    <a href="../../frondend/index/account.php" style="text-decoration: none; color: white;">
      <?php echo htmlspecialchars($_SESSION['user_username']); ?>
    </a>
    | <a href="../../frondend/giaodien/logout.php" style="color: red; text-decoration: none;">
        <i class="fas fa-sign-out-alt"></i> Đăng xuất
      </a>
  </span>
<?php else: ?>
  <a href="../../frondend/index/login.php"><i class="fas fa-user"></i> Đăng nhập</a>
<?php endif; ?>

    </div>
  </div>

  <!-- ==== BANNER ==== -->
  <div class="banner-section">
    <div class="main-banner">
      <div class="slide">
        <img src="../../images/banner1.png" alt="Banner 1" class="active">
        <img src="../../images/banner2.png" alt="Banner 2">
        <img src="../../images/banner3.png" alt="Banner 3">
        <img src="../../images/banner4.png" alt="Banner 4">
      </div>
      <div class="banner-controls">
        <button onclick="prevSlide()"><i class="fas fa-chevron-left"></i></button>
        <button onclick="nextSlide()"><i class="fas fa-chevron-right"></i></button>
      </div>
    </div>

    <div class="sub-banners">
      <img src="../../images/bannerphu1.png" alt="Sub 1">
      <img src="../../images/bannerphu2.png" alt="Sub 2">
      <img src="../../images/bannerphu3.png" alt="Sub 3">
    </div>
  </div>

</body>
</html>
