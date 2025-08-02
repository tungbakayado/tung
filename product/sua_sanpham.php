<?php
include '../db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM product WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Lấy danh sách danh mục
$category_sql = "SELECT * FROM category";
$category_result = mysqli_query($conn, $category_sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten = $_POST['ten'];
    $mota = $_POST['mota'];
    $gia = $_POST['gia'];
    $discount = $_POST['discount'];
    $quantity = $_POST['quantity'];
    $product_type = $_POST['product_type'];
    $category_id = $_POST['category_id']; // Lưu ID danh mục thay vì tên

    // Xử lý hình ảnh mới
    if (!empty($_FILES['hinh_anh']['name'])) {
        $hinh_anh = $_FILES['hinh_anh']['name'];
        $target = "../uploads/" . basename($hinh_anh);
        move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target);
    } else {
        $hinh_anh = $row['hinh_anh'];
    }

    // Cập nhật sản phẩm
    $sql_update = "UPDATE product 
                   SET ten=?, mota=?, gia=?, discount=?, quantity=?, product_type=?, hinh_anh=?, category_id=?
                   WHERE id=?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("ssdiissii", $ten, $mota, $gia, $discount, $quantity, $product_type, $hinh_anh, $category_id, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: danhsach_sanpham.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f2f2f2;
            padding: 30px;
        }
        .form-container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.6s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="form-container">
    <h3 class="text-center mb-4">📝 Sửa sản phẩm</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text" class="form-control" name="ten" value="<?= htmlspecialchars($row['ten']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea class="form-control" name="mota" rows="3" required><?= htmlspecialchars($row['mota']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Giá</label>
            <input type="number" class="form-control" name="gia" value="<?= htmlspecialchars($row['gia']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Giảm giá (Discount %)</label>
            <input type="number" class="form-control" name="discount" value="<?= htmlspecialchars($row['discount']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Số lượng</label>
            <input type="number" class="form-control" name="quantity" value="<?= htmlspecialchars($row['quantity']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Loại sản phẩm</label>
            <select class="form-select" name="product_type" required>
                <option value="normal" <?= $row['product_type'] == 'normal' ? 'selected' : '' ?>>Sản phẩm thường</option>
                <option value="flash_sale" <?= $row['product_type'] == 'flash_sale' ? 'selected' : '' ?>>Flash Sale</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Danh mục sản phẩm</label>
            <select class="form-select" name="category_id" required>
                <?php while ($cat = mysqli_fetch_assoc($category_result)): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $row['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Hình ảnh hiện tại</label><br>
            <img src="../uploads/<?= htmlspecialchars($row['hinh_anh']) ?>" width="120" class="rounded shadow">
        </div>

        <div class="mb-3">
            <label class="form-label">Đổi hình ảnh</label>
            <input type="file" class="form-control" name="hinh_anh">
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">💾 Cập nhật sản phẩm</button>
        </div>
    </form>
</div>

</body>
</html>
