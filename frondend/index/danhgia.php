<?php
session_start();
include '../../db.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo "<p style='color: red; text-align: center;'>Bạn cần đăng nhập để đánh giá.</p>";
    exit();
}

$user_id = $_SESSION['user_id']; 
$order_id = $_GET['order_id']; // Nhận order_id từ URL

// Lấy danh sách sản phẩm trong đơn hàng
$sql = "SELECT od.product_id, p.ten 
        FROM order_detail od
        JOIN product p ON od.product_id = p.id
        WHERE od.order_id = ?;";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đánh Giá Sản Phẩm</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .btn-submit {
            background-color: #28a745;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
            width: 100%;
            border-radius: 5px;
        }
        .btn-submit:hover {
            background-color: #218838;
        }
        textarea {
            width: 100%;
            height: 80px;
            padding: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center">Đánh Giá Sản Phẩm</h2>
    
    <?php while ($row = $result->fetch_assoc()): ?>
        <form method="POST" action="luu_danhgia.php">
            <p><b><?= htmlspecialchars($row['ten']) ?></b></p> <!-- Đã sửa lỗi -->
            <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
            <input type="hidden" name="user_id" value="<?= $user_id ?>">

            <label>Đánh giá (1-5):</label>
            <select name="rating" class="form-select" required>
                <option value="1">⭐</option>
                <option value="2">⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="5">⭐⭐⭐⭐⭐</option>
            </select>
            <br>

            <label>Bình luận:</label>
            <textarea name="comment" required></textarea>
            <br>

            <button type="submit" class="btn-submit">Gửi Đánh Giá</button>
        </form>
        <hr>
    <?php endwhile; ?>

    <a href="../../frondend/index/index.php" class="btn btn-secondary w-100 mt-3">Quay lại Trang Chủ</a>
</div>

</body>
</html>
