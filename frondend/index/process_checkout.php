<?php
session_start();
include '../../db.php';


$user_id = $_SESSION['user_id'];
$username = $_POST['username'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$total_price = $_POST['total_price'];
$payment_method = $_POST['payment_method']; // Lấy phương thức thanh toán

// Lưu đơn hàng vào database
$sql_order = "INSERT INTO orders (user_id, address, total_price, status)
              VALUES ('$user_id', '$address', '$total_price', 'pending')";

if ($conn->query($sql_order) === TRUE) {
    $order_id = $conn->insert_id;

    // Lưu sản phẩm trong giỏ hàng vào bảng order_items
    foreach ($_SESSION['cart'] as $product_id => $item) {
        $product_id = intval($product_id);
        $quantity = $item['quantity'];
        $price = $item['price'];
        $discount = isset($item['discount']) ? $item['discount'] : 0;
        $final_price = ($discount > 0) ? $price - ($price * $discount / 100) : $price;

        $sql_items = "INSERT INTO order_detail (order_id, product_id, quantity, price) 
        VALUES ('$order_id', '$product_id', '$quantity', '$price')";
$conn->query($sql_items);

    }

    // Xử lý thanh toán online nếu được chọn
    if ($payment_method === "online") {
        header("Location: online_payment.php?order_id=" . $order_id);
        exit;
    }

    // Xóa giỏ hàng sau khi đặt hàng thành công
    unset($_SESSION['cart']);
    header("Location: success.php");
} else {
    echo "Lỗi khi đặt hàng: " . $conn->error;
}


if ($conn->query($sql_insert_order)) {
    $order_id = $conn->insert_id; // Lấy order_id vừa tạo
    header("Location: checkout.php?order_id=$order_id");
    exit;
}

?>
