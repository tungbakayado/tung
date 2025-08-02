<?php
session_start();
include '../../db.php';

$headerPath = '../giaodien/header2.php';
$footerPath = '../giaodien/footer.php';

// Kiểm tra nếu giỏ hàng trống
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p style='text-align: center; color: #e60000; font-size: 18px;'>Giỏ hàng của bạn đang trống.</p>";
    echo "<p style='text-align: center;'><a href='../../frondend/index/index.php' class='back-btn'>Quay lại trang chủ</a></p>";
    exit(); // Kết thúc script tại đây nếu giỏ hàng trống
}

// Nếu có sản phẩm, tiếp tục hiển thị giỏ hàng
$total = 0;
foreach ($_SESSION['cart'] as $product_id => $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ Hàng</title>
    <link rel="stylesheet" href="../../giaodien/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $(".quantity-control input").on("change", function () {
        let product_id = $(this).closest("tr").find("input[name='product_id[]']").val();
        let new_quantity = $(this).val();
        let price = parseInt($(this).closest("tr").find(".price").text().replace(/\D/g, ""));

        $.ajax({
            url: "update_cart.php",
            type: "POST",
            data: { product_id: product_id, quantity: new_quantity },
            success: function (response) {
                let total_price = price * new_quantity;
                $(`input[name='quantity[${product_id}]']`).closest("tr").find(".total-price").text(total_price.toLocaleString() + "đ");

                // Cập nhật tổng tiền toàn bộ giỏ hàng
                let new_total = 0;
                $(".total-price").each(function () {
                    new_total += parseInt($(this).text().replace(/\D/g, ""));
                });
                $("#total-price").text(new_total.toLocaleString() + "đ");
            }
        });
    });
});
</script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
        }
        .cart-wrapper {
            max-width: 1200px;
            margin: 40px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        h2 {
            font-size: 30px;
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            padding: 15px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }
        td img {
            max-width: 100px;
            border-radius: 8px;
        }
        .quantity-control input {
            width: 60px;
            text-align: center;
            padding: 5px;
            font-size: 16px;
            margin: 0;
        }
        .total {
            font-size: 20px;
            text-align: right;
            margin-bottom: 20px;
        }
        .checkout-btn a {
            display: inline-block;
            padding: 12px 24px;
            background-color: rgb(24, 21, 219);
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            transition: 0.3s;
            text-align: center;
        }
        .checkout-btn a:hover {
            background-color: rgb(34, 20, 228);
        }
        .remove-btn {
            color: #e60000;
            text-decoration: none;
            font-weight: bold;
        }
        .remove-btn:hover {
            color: #ff0000;
        }
        .back-btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #ccc;
            color: black;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            transition: 0.3s;
            margin-left: 10px;
        }
        .back-btn:hover {
            background-color: #bbb;
        }
    </style>
</head>
<body>

<?php if (file_exists($headerPath)) include_once $headerPath; ?>

<div class="cart-wrapper">
    <h2>Giỏ Hàng của Bạn</h2>
    <form id="cart-form" action="" method="POST">
        <table id="cart-table">
            <thead>
                <tr>
                    <th>Tên sản phẩm</th>
                    <th>Hình ảnh</th>
                    <th>Số lượng</th>
                    <th>Giá</th>
                    <th>Tổng</th>
                    <th>Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $product_id => $item): ?>
                    <tr>
                        <td><?= $item['name'] ?></td>
                        <td><img src="../../uploads/<?= $item['image'] ?>" alt="<?= $item['name'] ?>"></td>
                        <td class="quantity-control">
                            <input type="hidden" name="product_id[]" value="<?= $product_id ?>">
                            <input type="number" name="quantity[<?= $product_id ?>]" value="<?= $item['quantity'] ?>" min="1" max="100" style="width: 60px;">
                        </td>
                        <td class="price"><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                        <td class="total-price"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</td>
                        <td><a href="remove_from_cart.php?id=<?= $product_id ?>" class="remove-btn">Xóa</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </form>

    <div class="total">
        <strong>Tổng cộng: <span id="total-price"><?= number_format($total, 0, ',', '.') ?>đ</span></strong>
    </div>

    <div class="checkout-btn">
        <a href="checkout.php">Tiến hành thanh toán</a>
        <a href="../../frondend/index/index.php" class="back-btn">Quay lại trang chủ</a>
    </div>
</div>

<?php if (file_exists($footerPath)) include_once $footerPath; ?>

</body>
</html>
