<?php
session_start();
include '../../db.php';

// Kiểm tra người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index/login.php");
    exit;
}

// Lấy thông tin người dùng
$user_id = $_SESSION['user_id'];
$sql_user = "SELECT * FROM users WHERE id = $user_id";
$result_user = $conn->query($sql_user);
if ($result_user && $result_user->num_rows > 0) {
    $user = $result_user->fetch_assoc();
    $username = $user['username'];
    $address = $user['address'];
    $phone = $user['phone'];
} else {
    echo "Không thể lấy thông tin tài khoản.";
    exit;
}

// Kiểm tra nếu có product_id được gửi từ form "Mua ngay"
if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // Lấy thông tin sản phẩm
    $sql_product = "SELECT * FROM product WHERE id = $product_id";
    $result_product = $conn->query($sql_product);
    if ($result_product && $result_product->num_rows > 0) {
        $product = $result_product->fetch_assoc();
        $product_name = $product['ten'];
        $product_price = $product['gia'];
        $discount = $product['discount'];
        $product_image = $product['hinh_anh'];

        $product_price_after_discount = ($discount > 0) ? $product_price - ($product_price * $discount / 100) : $product_price;
        $total_price = $product_price_after_discount * $quantity;
    } else {
        echo "Sản phẩm không tồn tại.";
        exit;
    }
} else {
    echo "Không có sản phẩm được chọn.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh Toán</title>
    <link rel="stylesheet" href="../../giaodien/style.css">
    <style>
        /* Custom styles for checkout page */
        body { font-family: Arial, sans-serif; background-color: #f8f8f8; margin: 0; padding: 0; }
        .checkout-container { max-width: 900px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background-color: #333; color: white; font-weight: bold; }
        img { width: 80px; height: 80px; border-radius: 5px; object-fit: cover; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; }
        button { width: 100%; padding: 12px; background: #ff4d4d; color: white; border: none; border-radius: 6px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background: #e60000; }
    </style>
</head>
<body>

<?php include '../giaodien/header2.php'; ?>

<div class="checkout-container">
    <h2>Thông Tin Thanh Toán</h2>

    <table>
        <thead>
            <tr>
                <th>Tên</th>
                <th>Hình ảnh</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= htmlspecialchars($product_name) ?></td>
                <td><img src="../../uploads/<?= htmlspecialchars($product_image) ?>" alt="<?= htmlspecialchars($product_name) ?>"></td>
                <td><?= number_format($product_price, 0, ',', '.') ?>đ</td>
                <td><?= $quantity ?></td>
                <td style="color: red; font-weight: bold;"><?= number_format($total_price, 0, ',', '.') ?>đ</td>
            </tr>
        </tbody>
    </table>

    <form action="process_checkout.php" method="POST">
        <input type="hidden" name="total_price" value="<?= $total_price ?>">
        <input type="hidden" name="product_id" value="<?= $product_id ?>">
        <input type="hidden" name="quantity" value="<?= $quantity ?>">

        <div class="form-group">
            <label>Họ và tên:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" required>
        </div>
        <div class="form-group">
            <label>Địa chỉ:</label>
            <input type="text" name="address" value="<?= htmlspecialchars($address) ?>" required>
        </div>
        <div class="form-group">
            <label>Số điện thoại:</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>" required>
        </div>
        <div class="form-group">
        <label>Phương thức thanh toán:</label>
        <input type="radio" name="payment_method" value="cod" checked> Thanh toán khi nhận hàng (COD)
        <input type="radio" name="payment_method" value="online"> Thanh toán online
    </div>

        <button type="submit">Xác nhận đặt hàng</button>
    </form>

    <div class="total">
        <strong>Tổng cộng: <span id="total-price"><?= number_format($total_price, 0, ',', '.') ?>đ</span></strong>
    </div>

</div>

<?php include '../giaodien/footer.php'; ?>

</body>
</html>