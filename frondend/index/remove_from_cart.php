<?php
session_start();

// Kiểm tra nếu có ID sản phẩm cần xóa
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Kiểm tra nếu sản phẩm tồn tại trong giỏ hàng
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]); // Xóa sản phẩm khỏi giỏ hàng
    }

    // Kiểm tra nếu giỏ hàng trống, chuyển hướng về trang giỏ hàng
    if (empty($_SESSION['cart'])) {
        echo "<p style='text-align: center; color: #e60000; font-size: 18px;'>Giỏ hàng của bạn hiện tại đã trống.</p>";
        echo "<p style='text-align: center;'><a href='../../frondend/index/index.php' class='back-btn'>Quay lại trang chủ</a></p>";
        exit();
    }

    // Sau khi xóa, chuyển hướng về trang giỏ hàng
    header('Location: cart.php');
    exit();
} else {
    // Nếu không có ID, quay lại trang giỏ hàng
    header('Location: cart.php');
    exit();
}
?>
