<?php
session_start();
include '../../db.php';

if (!isset($_GET['order_id'])) {
    header("Location: ../index/index.php");
    exit;
}

$order_id = $_GET['order_id'];

// Hiển thị trang thanh toán với cổng VNPay hoặc Momo
echo "<h2>Thanh toán đơn hàng #$order_id</h2>";
echo "<p>Vui lòng chọn cổng thanh toán:</p>";
echo '<a href="vnpay_payment.php?order_id=' . $order_id . '">Thanh toán qua VNPay</a>';
echo '<a href="momo_payment.php?order_id=' . $order_id . '">Thanh toán qua Momo</a>';
?>
