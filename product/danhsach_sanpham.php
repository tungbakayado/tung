<?php
include '../db.php';

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style2.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h3>ADMIN MENU</h3>
    <a href="../frondend/admin/dashboard.php"><i>🏠</i> Trang chủ</a>
    <a href="../thongke/thongke.php"><i>📊</i> Thống kê</a>
    <a href="../product/danhsach_sanpham.php"><i>📁</i> Quản lý Sản phẩm</a>
    <a href="../donhang/danhsach_donhang.php"><i>🛒</i> Đơn hàng</a>
    <a href="../message/messages.php"><i>💬</i> Tin nhắn</a>
    <a href="../review/reply_review.php"><i>🔔</i> Thông báo <span class="badge bg-warning text-dark">0</span></a>
    <a href="../frondend/admin/logout.php" style="color: #ff4d4f;"><i>🚪</i> Đăng xuất</a>
</div>

<!-- Main content -->
<div class="main">
    <h2 class="mb-3">Danh sách sản phẩm</h2>
    <a href="them_sanpham.php" class="btn btn-primary mb-3">➕ Thêm sản phẩm</a>

    <table class="table table-bordered table-hover text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Mô tả</th>
                <th>Hình ảnh</th>
                <th>Giá</th>
                <th>Discount</th>
                <th>Số lượng</th>
                <th>Loại SP</th>
                <th>Danh mục</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // JOIN product với category để lấy tên danh mục
        $sql = "SELECT product.*, category.name AS category_name 
                FROM product 
                LEFT JOIN category ON product.category_id = category.id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><a href="detail_sanpham.php?id=<?= $row['id'] ?>"><?= $row['ten'] ?></a></td>
            <td><?= $row['mota'] ?></td>
            <td><img src="../uploads/<?= $row['hinh_anh'] ?>" width="80" alt="Ảnh sản phẩm"></td>
            <td><?= number_format($row['gia'], 0, ',', '.') ?> VND</td>
            <td><?= $row['discount'] ? number_format($row['discount'], 0, ',', '.') . "%" : "Không có" ?></td>
            <td><?= $row['quantity'] ?></td>
            <td>
                <?php if ($row['product_type'] == 'flash_sale'): ?>
                    <span class="badge bg-danger">Flash Sale</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Thường</span>
                <?php endif; ?>
            </td>
            <td><?= $row['category_name'] ?? 'Không xác định' ?></td>
            <td>
                <a href="sua_sanpham.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">✏️Sửa</a>
                <a href="xoa_sanpham.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa sản phẩm này?');">🗑️ Xóa</a>
            </td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="10">Không có sản phẩm nào.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
