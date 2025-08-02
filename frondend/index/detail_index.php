<?php
include '../../db.php';

$headerPath = '../giaodien/header2.php';
$footerPath = '../giaodien/footer.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM product WHERE id = $id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $ten = $product['ten'];
        $gia = $product['gia'];
        $discount = $product['discount'];
        $gia_giam = ($discount > 0) ? $gia - ($gia * $discount / 100) : $gia;
        $hinh_anh = $product['hinh_anh'];
        $mota = isset($product['mota']) ? $product['mota'] : "Chưa có mô tả sản phẩm.";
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
    <title>Chi Tiết Sản Phẩm - <?= $ten ?></title>
    <link rel="stylesheet" href="../../giaodien/style.css">
    <style>
        body {
            background-color: #f9f9f9;
            font-family: Arial, sans-serif;
        }
        .product-detail {
            max-width: 1200px;
            margin: 40px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }
        .product-detail img {
            width: 400px;
            max-width: 100%;
            border-radius: 10px;
            object-fit: cover;
        }
        .product-info {
            flex: 1;
            min-width: 300px;
        }
        .product-info h3 {
            font-size: 28px;
            margin-bottom: 15px;
        }
        .product-info .price {
            font-size: 22px;
            margin-bottom: 10px;
        }
        .product-info .price .old-price {
            font-size: 18px;
            text-decoration: line-through;
            color: #999;
            margin-left: 10px;
        }
        .product-info .discount {
            font-size: 18px;
            color: #e60000;
        }
        .product-info .mota {
            margin-top: 20px;
            line-height: 1.6;
            font-size: 16px;
            color: #333;
        }
        .product-buttons {
            margin-top: 25px;
        }
        .product-buttons a {
            display: inline-block;
            padding: 12px 24px;
            margin-right: 15px;
            background-color: #ff4d4d;
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            transition: 0.3s;
        }
        .product-buttons a:hover {
            opacity: 0.85;
        }
        .product-buttons a.cart-btn {
            background-color: #007bff;
        }
   
        .back-btn-wrapper {
    margin: 20px 0 0 20px;
}

.back-btn {
    background-color:rgb(206, 78, 78);
    color: white;
    padding: 8px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;
    display: inline-block;
    transition: 0.3s;
}
.back-btn:hover {
    background-color:rgb(240, 15, 15);
}
.reviews {
    margin-top: 30px;
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.reviews h3 {
    font-size: 22px;
    font-weight: bold;
    color: #333;
    margin-bottom: 15px;
}

.review-list {
    list-style: none;
    padding: 0;
}

.review-item {
    padding: 15px;
    margin-bottom: 10px;
    background: #f9f9f9;
    border-radius: 8px;
    box-shadow: 0px 1px 5px rgba(0, 0, 0, 0.1);
}

.review-item p {
    margin: 5px 0;
    font-size: 16px;
    color: #444;
}

.review-item strong {
    font-size: 17px;
    color: #000;
}

.review-item .review-meta {
    font-size: 14px;
    color: #777;
}

.review-item .stars {
    color: #FFD700;
    font-size: 18px;
}
.admin-reply {
    margin-top: 10px;
    padding: 10px;
    background: #f1f1f1;
    border-left: 4px solid #007bff;
    border-radius: 5px;
}

.admin-reply strong {
    color: #007bff;
}

    </style>
</head>
<body>


<?php if (file_exists($headerPath)) include_once $headerPath; ?>

<div class="wrapper">
<!-- Nút quay lại ngay dưới header -->
<div class="back-btn-wrapper">
    <a href="javascript:history.back()" class="back-btn">← Quay lại</a>
</div>

<div class="product-detail">
    <img src="../../uploads/<?= $hinh_anh ?>" alt="<?= $ten ?>">
    <div class="product-info">
        <h3><?= $ten ?></h3>
        <p class="price">
            <strong style="color: red;"><?= number_format($gia_giam, 0, ',', '.') ?>đ</strong>
            <?php if ($discount > 0): ?>
                <span class="old-price"><?= number_format($gia, 0, ',', '.') ?>đ</span>
            <?php endif; ?>
        </p>
        <?php if ($discount > 0): ?>
            <p class="discount">Giảm giá: <?= $discount ?>%</p>
        <?php endif; ?>
        <div class="mota">
            <strong>Mô tả sản phẩm:</strong><br>
            <?= nl2br($mota) ?>
        </div>
        <!-- Nút Mua Ngay và Thêm Vào Giỏ Hàng -->
<div class="product-buttons">
   <!-- Nút Mua Ngay -->
<form action="checkout2.php" method="POST" style="display:inline-block;">
    <input type="hidden" name="product_id" value="<?= $id ?>">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-btn">Mua ngay</button>
</form>
<!-- Nút Them vao gio hang -->
    <form action="add_to_cart.php" method="POST" style="display:inline-block;">
        <input type="hidden" name="product_id" value="<?= $id ?>">
        <input type="hidden" name="quantity" value="1">
        <button type="submit" class="cart-btn">Thêm vào giỏ hàng</button>
    </form>
</div>
</div>

</div>
<?php
$review_sql = "SELECT r.id AS review_id, r.rating, r.comment, r.created_at, u.username 
               FROM reviews r 
               JOIN users u ON r.user_id = u.id
               WHERE r.product_id = ? 
               ORDER BY r.created_at DESC";
$stmt_review = $conn->prepare($review_sql);
$stmt_review->bind_param("i", $id);
$stmt_review->execute();
$result_review = $stmt_review->get_result();

if ($result_review->num_rows > 0): ?>
    <ul class="review-list">
        <?php while ($review = $result_review->fetch_assoc()): ?>
            <li class="review-item">
                <p><strong><?= htmlspecialchars($review['username']) ?></strong> - <?= date("d/m/Y H:i", strtotime($review['created_at'])) ?></p>
                <p>⭐ <?= str_repeat('⭐', $review['rating']) ?></p>
                <p><?= nl2br(htmlspecialchars($review['comment'])) ?></p>

                <!-- Lấy phản hồi của admin nếu có -->
                <?php
                $reply_sql = "SELECT rr.reply, rr.created_at, a.username AS admin_name
                              FROM review_replies rr
                              JOIN admin a ON rr.admin_id = a.id
                              WHERE rr.review_id = ?";
                $stmt_reply = $conn->prepare($reply_sql);
                $stmt_reply->bind_param("i", $review['review_id']);
                $stmt_reply->execute();
                $result_reply = $stmt_reply->get_result();

                if ($result_reply->num_rows > 0): ?>
                    <div class="admin-reply">
                        <strong>Phản hồi:</strong>
                        <?php while ($reply = $result_reply->fetch_assoc()): ?>
                            <p><em><?= nl2br(htmlspecialchars($reply['reply'])) ?></em> <br>
                            <small>- <?= htmlspecialchars($reply['admin_name']) ?>, <?= date("d/m/Y H:i", strtotime($reply['created_at'])) ?></small></p>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </li>
        <?php endwhile; ?>
    </ul>
<?php else: ?>
    <p>Chưa có đánh giá nào.</p>
<?php endif; ?>

<?php if (file_exists($footerPath)) include_once $footerPath; ?>

</body>
</html>
