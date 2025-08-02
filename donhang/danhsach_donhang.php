<?php
include '../db.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Đơn hàng</title>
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
    <a href="danhsach_donhang.php"><i>🛒</i> Đơn hàng</a>
    <a href="../message/messages.php"><i>💬</i> Tin nhắn</a>
    <a href="../review/reply_review.php"><i>🔔</i> Thông báo <span class="badge bg-warning text-dark">0</span></a>
    <a href="../../frondend/admin/logout.php" style="color: #ff4d4f;"><i>🚪</i> Đăng xuất</a>
</div>

<!-- Main content -->
<div class="main">
    <h2 class="mb-3">Danh sách Đơn hàng</h2>

    <table class="table table-bordered table-hover text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>Order ID</th>
                <th>Người đặt</th>
                <th>Địa chỉ</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Ngày đặt</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // Lấy danh sách đơn hàng cùng thông tin người dùng
        $sql = "SELECT orders.*, users.username 
                FROM orders 
                JOIN users ON orders.user_id = users.id 
                ORDER BY orders.created_at DESC";
        $result = $conn->query($sql);
        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['order_id'] ?></td>
            <td><?= $row['username'] ?></td>
            <td><?= $row['address'] ?></td>
            <td><?= number_format($row['total_price'], 0, ',', '.') ?> VND</td>
            <td>
                <select class="form-select form-select-sm status-dropdown" data-order-id="<?= $row['order_id'] ?>">
                    <?php
                    $statuses = ['Pending', 'Processing', 'Shipped', 'Delivered'];
                    foreach ($statuses as $status) {
                        $selected = ($row['status'] == $status) ? "selected" : "";
                        echo "<option value='$status' $selected>$status</option>";
                    }
                    ?>
                </select>
            </td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <a href="chitiet_donhang.php?order_id=<?= $row['order_id'] ?>" class="btn btn-sm btn-info">📜 Xem</a>
                <a href="xoa_donhang.php?order_id=<?= $row['order_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa đơn hàng này?');">🗑️ Xóa</a>
            </td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="7">Không có đơn hàng nào.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $(".status-dropdown").change(function() {
        var order_id = $(this).data("order-id");
        var new_status = $(this).val();
        
        $.post("capnhat_trangthai.php", { order_id: order_id, status: new_status }, function(response) {
            if (response.trim() === "success") {
                alert("Cập nhật trạng thái thành công!");
                location.reload(); // Tải lại trang để cập nhật giao diện
            } else {
                alert("Lỗi: " + response);
            }
        });
    });
});
</script>

</body>
</html>
