<?php
session_start();
include '../../db.php'; // Kết nối database

// Kiểm tra nếu chưa đăng nhập thì chuyển về trang login
if (!isset($_SESSION["admin_id"])) {
    header("Location: login_admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>DashBoard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../css/style2.css">
</head>
<body>
<!-- Sidebar -->
<div class="sidebar">
    <h3>ADMIN MENU</h3>
    <a href="../../frondend/admin/dashboard.php"><i>🏠</i> Trang chủ</a>
    <a href="../../thongke/thongke.php"><i>📊</i> Thống kê</a>
    <a href="../../product/danhsach_sanpham.php"><i>📁</i> Quản lý Sản phẩm</a>
    <a href="../../donhang/danhsach_donhang.php"><i>🛒</i> Đơn hàng</a>
    <a href="../../message/messages.php"><i>💬</i> Tin nhắn</a>
    <a href="../../review/reply_review.php"><i>🔔</i> Thông báo <span class="badge bg-warning text-dark">0</span></a>
    <a href="logout.php" style="color: #ff4d4f;"><i>🚪</i> Đăng xuất</a>
</div>

<!-- ✅ THÊM div class="main" bọc phần nội dung -->
<div class="main">
    <div class="welcome-box">
        <h3>👋 Xin chào, Nhân viên quản trị!</h3>
        <p>Chúc bạn một ngày làm việc hiệu quả và tràn đầy năng lượng 🌟</p>
    </div>
</div>


</body>
</html>
