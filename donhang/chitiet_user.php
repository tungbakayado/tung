<?php
include '../db.php';

if (!isset($_GET['order_id'])) {
    die("ID đơn hàng không hợp lệ!");
}

$order_id = intval($_GET['order_id']);

// Lấy thông tin đơn hàng và người đặt
$sql_order = "SELECT orders.*, users.username, users.email 
              FROM orders 
              JOIN users ON orders.user_id = users.id 
              WHERE orders.order_id = $order_id";
$result_order = $conn->query($sql_order);

if ($result_order->num_rows == 0) {
    die("Đơn hàng không tồn tại!");
}

$order = $result_order->fetch_assoc();

// Lấy danh sách sản phẩm trong đơn hàng
$sql_items = "SELECT order_detail.*, product.ten, product.hinh_anh 
              FROM order_detail 
              JOIN product ON order_detail.product_id = product.id 
              WHERE order_detail.order_id = $order_id";
$result_items = $conn->query($sql_items);

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Chi tiết đơn hàng #<?= $order['order_id'] ?></h2>
    <table class="table table-bordered">
        <tr><th>Người đặt</th><td><?= $order['username'] ?> (<?= $order['email'] ?>)</td></tr>
        <tr><th>Địa chỉ</th><td><?= $order['address'] ?></td></tr>
        <tr><th>Tổng tiền</th><td><?= number_format($order['total_price'], 0, ',', '.') ?> VND</td></tr>
        <tr><th>Trạng thái</th>
            <td>
                <span class="badge bg-<?php
                    switch ($order['status']) {
                        case 'Pending': echo 'warning'; break;
                        case 'Processing': echo 'primary'; break;
                        case 'Shipped': echo 'info'; break;
                        case 'Delivered': echo 'success'; break;
                        case 'Cancelled': echo 'danger'; break;
                    }
                ?>">
                    <?= $order['status'] ?>
                </span>
            </td>
        </tr>
        <tr><th>Ngày đặt</th><td><?= $order['created_at'] ?></td></tr>
    </table>

    <h4>Sản phẩm trong đơn</h4>
    <table class="table table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Tổng</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($item = $result_items->fetch_assoc()): ?>
        <tr>
            <td><img src="../uploads/<?= $item['hinh_anh'] ?>" width="80"></td>
            <td><?= $item['ten'] ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= number_format($item['price'], 0, ',', '.') ?> VND</td>
            <td><?= number_format($item['quantity'] * $item['price'], 0, ',', '.') ?> VND</td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <a href="../frondend/index/donhang.php" class="btn btn-secondary">⬅ Quay lại</a>
</div>
</body>
</html>
