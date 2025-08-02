<?php
session_start();
include '../../db.php';

// Kiểm tra nếu có id sản phẩm và số lượng gửi từ form
if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // Lấy thông tin sản phẩm từ cơ sở dữ liệu
    $sql = "SELECT * FROM product WHERE id = $product_id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $product_name = $product['ten'];
        $product_price = $product['gia'];
        $product_image = $product['hinh_anh'];
        $discount = $product['discount'];
        $product_price_discounted = ($discount > 0) ? $product_price - ($product_price * $discount / 100) : $product_price;
        
        // Kiểm tra nếu giỏ hàng đã tồn tại trong session
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Kiểm tra nếu sản phẩm đã có trong giỏ hàng
        if (isset($_SESSION['cart'][$product_id])) {
            // Cập nhật số lượng sản phẩm trong giỏ
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            // Thêm sản phẩm mới vào giỏ hàng
            $_SESSION['cart'][$product_id] = [
                'name' => $product_name,
                'price' => $product_price_discounted,
                'quantity' => $quantity,
                'image' => $product_image,
            ];
        }

        // Chuyển hướng về trang giỏ hàng hoặc trang sản phẩm
        header('Location: cart.php');
        exit();
    } else {
        echo "Sản phẩm không tồn tại.";
        exit;
    }
} else {
    echo "Thông tin không hợp lệ.";
    exit;
}
?>
