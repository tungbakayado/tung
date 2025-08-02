<?php if (session_status() == PHP_SESSION_NONE) {
    session_start();
} ?>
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
    <span><i class="fas fa-user"></i> <?php echo $_SESSION['user_username']; ?> | 
        <a href="../../frondend/giaodien/logout.php" style="color: red;">Đăng xuất</a>
    </span>
<?php else: ?>
    <a href="../../frondend/index/login.php"><i class="fas fa-user"></i> Đăng nhập</a>
<?php endif; ?>
    </div>
  </div>

</body>
</html>
