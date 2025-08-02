<?php
include '../db.php';

if (!isset($_GET['order_id'])) {
    die("ID đơn hàng không hợp lệ!");
}

$order_id = intval($_GET['order_id']);

// Kiểm tra đơn hàng có tồn tại không
$sql_check = "SELECT * FROM orders WHERE order_id = $order_id";
$result = $conn->query($sql_check);

if ($result->num_rows == 0) {
    die("Đơn hàng không tồn tại!");
}

// Xóa các sản phẩm trong đơn hàng
$sql_delete_items = "DELETE FROM order_detail WHERE order_id = $order_id";
$conn->query($sql_delete_items);

// Xóa đơn hàng
$sql_delete_order = "DELETE FROM orders WHERE order_id = $order_id";
if ($conn->query($sql_delete_order)) {
    echo "<script>alert('Xóa đơn hàng thành công!'); window.location.href='danhsach_donhang.php';</script>";
} else {
    echo "Lỗi khi xóa đơn hàng: " . $conn->error;
}
?>
