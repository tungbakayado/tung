<?php
// Kết nối CSDL
include '../../db.php';

// Header và Footer
$headerPath = '../giaodien/header.php';
$footerPath = '../giaodien/footer.php';

// Lấy từ khóa tìm kiếm
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm: <?= htmlspecialchars($keyword) ?></title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<?php if (file_exists($headerPath)) include_once $headerPath; ?>

<h3 class="section-title">
    🔍 KẾT QUẢ TÌM KIẾM: "<?= htmlspecialchars($keyword) ?>"
</h3>

<div class="products-container">
<?php
if (!empty($keyword)) {
    $keyword_esc = $conn->real_escape_string($keyword);
    $sql = "SELECT * FROM product WHERE ten LIKE '%$keyword_esc%' ORDER BY id DESC LIMIT 20";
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
            <img src="../../uploads/<?= $hinh_anh ?>" alt="<?= $ten ?>">
            <div class="product-title"><?= $ten ?></div>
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
<?php
        endwhile;
    else:
        echo "<p style='padding: 20px;'>Không có sản phẩm phù hợp với từ khóa.</p>";
    endif;
} else {
    echo "<p style='padding: 20px;'>Vui lòng nhập từ khóa tìm kiếm.</p>";
}
?>
</div>

<?php if (file_exists($footerPath)) include_once $footerPath; ?>

</body>
</html>
