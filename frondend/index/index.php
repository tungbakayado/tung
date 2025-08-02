<?php
// Kết nối CSDL
include '../../db.php';

// Header và Footer
$headerPath = '../giaodien/header.php';
$footerPath = '../giaodien/footer.php';


// Lấy dữ liệu tìm kiếm và danh mục
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ - Điện Thoại</title>
    <link rel="stylesheet" href="../../css/style.css">
    <script src="../../js/script2.js"></script>
    <style>
        .category-section {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 15px 10px;
        }
        .category-item {
            padding: 6px 16px;
            background-color: #f5f5f5;
            border-radius: 16px;
            text-decoration: none;
            color: #000;
            font-size: 14px;
            border: 1px solid #ddd;
            transition: background-color 0.3s ease;
        }
        .category-item:hover,
        .category-item.active {
            background-color: #ddd;
            font-weight: bold;
        }
/* 🟢 Nút chat */
#chat-button {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #0084ff;
    color: white;
    padding: 12px 20px;
    border-radius: 30px;
    cursor: pointer;
    font-weight: bold;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
    transition: all 0.3s;
}

#chat-button:hover {
    background: #005bb5;
}

/* 🟡 Hộp chat */
#chat-box {
    display: none;
    position: fixed;
    bottom: 80px;
    right: 20px;
    width: 320px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    animation: fadeIn 0.3s ease-in-out;
}

/* 🔴 Header chat */
#chat-header {
    background: #0084ff;
    color: white;
    padding: 10px;
    font-size: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
}

#chat-header button {
    background: none;
    border: none;
    color: white;
    font-size: 18px;
    cursor: pointer;
}

/* 🟠 Nội dung chat */
#chat-content {
    height: 400px;
    padding: 10px;
    overflow-y: auto;
    background: #f5f5f5;
}

/* 🟣 Hộp tin nhắn */
.chat-message {
    max-width: 80%;
    padding: 8px 12px;
    margin: 5px 0;
    border-radius: 10px;
    font-size: 14px;
}

.chat-message.agent {
    background: #0084ff;
    color: white;
    text-align: left;
    border-bottom-left-radius: 2px;
}

.chat-message.user {
    background: #e1ffc7;
    color: #333;
    text-align: right;
    border-bottom-right-radius: 2px;
    align-self: flex-end;
}

/* 🟢 Ô nhập tin nhắn */
#chat-input-container {
    display: flex;
    border-top: 1px solid #ddd;
}

#chat-input {
    flex: 1;
    padding: 10px;
    border: none;
    outline: none;
    font-size: 14px;
}

#send-chat {
    background: #0084ff;
    border: none;
    padding: 10px;
    cursor: pointer;
    color: white;
    font-size: 16px;
    transition: all 0.3s;
}

#send-chat:hover {
    background: #005bb5;
}

/* 🟣 Hiệu ứng hiển thị chat */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

    </style>
</head>
<body>

<?php if (file_exists($headerPath)) include_once $headerPath; ?>

<script>
// Lưu & phục hồi vị trí scroll
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.category-item').forEach(item => {
        item.addEventListener('click', function () {
            sessionStorage.setItem('scrollY', window.scrollY);
        });
    });

    const scrollY = sessionStorage.getItem('scrollY');
    if (scrollY !== null) {
        window.scrollTo(0, parseInt(scrollY));
        sessionStorage.removeItem('scrollY');
    }
});
</script>

<!-- 🔥 FLASH SALE -->
<div class="flash-sale-section">
    <h3 class="section-title" style="color: red;">🔥 FLASH SALE</h3>
    <div class="products-container" id="flashSaleSlider">
    <?php
    $sql_flash = "SELECT * FROM product WHERE product_type = 'flash_sale' ORDER BY id DESC LIMIT 10";
    $result_flash = $conn->query($sql_flash);
    if ($result_flash && $result_flash->num_rows > 0):
        while ($row = $result_flash->fetch_assoc()):
            $id = $row['id'];
            $ten = $row['ten'];
            $gia = $row['gia'];
            $discount = $row['discount'];
            $gia_giam = ($discount > 0) ? $gia - ($gia * $discount / 100) : $gia;
            $hinh_anh = $row['hinh_anh'];
    ?>
        <a href="detail_index.php?id=<?= $id ?>" class="product-link">
            <div class="product-card">
                <?php if ($discount > 0): ?>
                    <div class="discount-badge">Giảm <?= $discount ?>%</div>
                <?php endif; ?>
                <img src="../../uploads/<?= $hinh_anh ?>" alt="<?= htmlspecialchars($ten) ?>">
                <div class="product-title"><?= htmlspecialchars($ten) ?></div>
                <div class="price">
                    <strong style="color: red;"><?= number_format($gia_giam, 0, ',', '.') ?>đ</strong>
                    <?php if ($discount > 0): ?>
                        <span class="old-price"><?= number_format($gia, 0, ',', '.') ?>đ</span>
                    <?php endif; ?>
                </div>
                <div>
                    <span class="rating">★★★★★</span>
                    <span class="favorite">♥</span>
                </div>
            </div>
        </a>
    <?php endwhile; else: ?>
        <p style="padding: 20px;">Không có sản phẩm Flash Sale.</p>
    <?php endif; ?>
    </div>
</div>
<!-- 📂 DANH MỤC -->
<div class="category-section">
    <?php
    $sql_category = "SELECT * FROM category ORDER BY name ASC"; // sửa lại tên cột là name
    $result_category = $conn->query($sql_category);
    if ($result_category && $result_category->num_rows > 0):
        while ($cat = $result_category->fetch_assoc()):
            $active = ($category_id == $cat['id']) ? 'active' : '';
    ?>
        <a href="index.php?category=<?= $cat['id'] ?>" class="category-item <?= $active ?>">
            <?= htmlspecialchars($cat['name']) ?>
        </a>
    <?php endwhile; endif; ?>
    <a href="index.php" class="category-item <?= ($category_id == 0 && $keyword == '') ? 'active' : '' ?>">Xem tất cả</a>
</div>

<!-- 📱 SẢN PHẨM -->
<h3 class="section-title">
    <?php if (!empty($keyword)): ?>
        🔍 KẾT QUẢ TÌM KIẾM: "<?= htmlspecialchars($keyword) ?>"
    <?php else: ?>
        📱 ĐIỆN THOẠI NỔI BẬT
    <?php endif; ?>
</h3>
<div class="products-container">
<?php
// Truy vấn sản phẩm theo từ khóa hoặc danh mục
if (!empty($keyword)) {
    $keyword_esc = $conn->real_escape_string($keyword);
    $sql = "SELECT * FROM product WHERE ten LIKE '%$keyword_esc%' ORDER BY id DESC LIMIT 20";
} elseif ($category_id > 0) {
    $sql = "SELECT * FROM product WHERE category_id = $category_id ORDER BY id DESC LIMIT 20"; // Sửa dòng này
} else {
    $sql = "SELECT * FROM product ORDER BY id DESC LIMIT 20";
}


$result = $conn->query($sql);
if ($result && $result->num_rows > 0):
    while ($row = $result->fetch_assoc()):
        $id = $row['id'];
        $ten = $row['ten'];
        $gia = $row['gia'];
        $discount = $row['discount'];
        $gia_giam = ($discount > 0) ? $gia - ($gia * $discount / 100) : $gia;
        $hinh_anh = $row['hinh_anh'];
?>
    <a href="detail_index.php?id=<?= $id ?>" class="product-link">
        <div class="product-card">
            <?php if ($discount > 0): ?>
                <div class="discount-badge">Giảm <?= $discount ?>%</div>
            <?php endif; ?>
            <img src="../../uploads/<?= $hinh_anh ?>" alt="<?= htmlspecialchars($ten) ?>">
            <div class="product-title"><?= htmlspecialchars($ten) ?></div>
            <div class="price">
                <strong style="color: red;"><?= number_format($gia_giam, 0, ',', '.') ?>đ</strong>
                <?php if ($discount > 0): ?>
                    <span class="old-price"><?= number_format($gia, 0, ',', '.') ?>đ</span>
                <?php endif; ?>
            </div>
            <div>
                <span class="rating">★★★★★</span>
                <span class="favorite">♥</span>
            </div>
        </div>
    </a>
<?php endwhile; else: ?>
    <p style="padding: 20px;">Không có sản phẩm phù hợp.</p>
<?php endif; ?>
</div>
<!-- Nút mở chat -->
<div id="chat-button" onclick="window.location.href='chat_support.php'">
    💬 Chat với nhân viên
</div>
<?php if (file_exists($footerPath)) include_once $footerPath; ?>
</body>
</html>