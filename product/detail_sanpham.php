<?php
include '../db.php';

if (!isset($_GET['id'])) {
    echo "Không tìm thấy sản phẩm.";
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM product WHERE id = '$id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Sản phẩm không tồn tại.";
    exit;
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết sản phẩm</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style2.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h3>ADMIN MENU</h3>
    <a href="../frondend/admin/dashboard.php"><i>🏠</i> Trang chủ</a>
    <a href="#"><i>📊</i> Thống kê</a>
    <a href="../product/danhsach_sanpham.php"><i>📁</i> Quản lý Sản phẩm</a>
    <a href="#"><i>🛒</i> Đơn hàng</a>
    <a href="#"><i>💬</i> Tin nhắn</a>
    <a href="#"><i>🔔</i> Thông báo <span class="badge bg-warning text-dark">0</span></a>
    <a href="#" style="color: #ff4d4f;"><i>🚪</i> Đăng xuất</a>
</div>

<!-- Main content -->
<div class="main p-4">
    <h2 class="mb-4">Chi tiết sản phẩm</h2>
    <div class="card shadow p-4">
        <div class="row">
            <div class="col-md-4 text-center">
                <img src="../uploads/<?= $row['hinh_anh'] ?>" class="img-fluid rounded border" alt="Ảnh sản phẩm">
            </div>
            <div class="col-md-8">
                <h3><?= $row['ten'] ?></h3>
                <p><strong>Mô tả:</strong> <?= nl2br(preg_replace('/\.\s*/', '.<br>', $row['mota'])) ?></p>
                <p><strong>Giá:</strong> <?= number_format($row['gia'], 0, ',', '.') ?> VND</p>
                <p><strong>Discount:</strong> <?= $row['discount'] ? number_format($row['discount'], 0, ',', '.') . "%" : "Không có" ?></p>
                <p><strong>Số lượng còn:</strong> <?= $row['quantity'] ?></p>
                <p><strong>Loại sản phẩm:</strong> 
                    <?php if ($row['product_type'] == 'flash_sale'): ?>
                        <span class="badge bg-danger">Flash Sale</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Thường</span>
                    <?php endif; ?>
                </p>
                <a href="danhsach_sanpham.php" class="btn btn-secondary mt-3">⬅ Quay lại danh sách</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
