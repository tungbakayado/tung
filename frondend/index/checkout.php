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

// Tính tổng tiền giỏ hàng
$total = 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh Toán</title>
    <link rel="stylesheet" href="../../giaodien/style.css">
    <style>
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
            <?php foreach ($_SESSION['cart'] as $product_id => $item):
                $product_id = intval($product_id);
                $quantity = $item['quantity'];
                $gia = $item['price'];
                $discount = isset($item['discount']) ? $item['discount'] : 0;
                $gia_giam = ($discount > 0) ? $gia - ($gia * $discount / 100) : $gia;
                $total_price_per_item = $gia_giam * $quantity;
                $total += $total_price_per_item;
            ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><img src="../../uploads/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"></td>
                    <td><?= number_format($gia, 0, ',', '.') ?>đ</td>
                    <td><?= $quantity ?></td>
                    <td style="color: red; font-weight: bold;"><?= number_format($total_price_per_item, 0, ',', '.') ?>đ</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <form action="process_checkout.php" method="POST">
    <input type="hidden" name="total_price" value="<?= $total ?>">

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

</div>

<?php include '../giaodien/footer.php'; ?>

</body>
</html>
