<?php
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten = $_POST['ten'];
    $mota = $_POST['mota'];
    $gia = $_POST['gia'];
    $discount = $_POST['discount'];
    $quantity = $_POST['quantity'];
    $product_type = $_POST['product_type'];
    $category_id = $_POST['category_id']; // ✅ Lấy category_id
    $hinh_anh = $_FILES['hinh_anh']['name'];

    // Xử lý upload ảnh
    $target = "../uploads/" . basename($hinh_anh);
    move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target);

    // Thêm dữ liệu vào bảng (KHÔNG cần id, MySQL tự tăng)
    $sql = "INSERT INTO product (ten, mota, gia, discount, quantity, product_type, hinh_anh, category_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdiissi", $ten, $mota, $gia, $discount, $quantity, $product_type, $hinh_anh, $category_id);
    $stmt->execute();

    // Chuyển hướng
    header("Location: danhsach_sanpham.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            padding: 30px;
            font-family: Arial, sans-serif;
        }
        form {
            max-width: 600px;
            margin: auto;
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

<form method="POST" enctype="multipart/form-data">
    <h2>Thêm sản phẩm</h2>

    <div class="mb-3">
        <label class="form-label">Tên sản phẩm</label>
        <input type="text" class="form-control" name="ten" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea class="form-control" name="mota" rows="4" required></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Giá</label>
        <input type="number" class="form-control" name="gia" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Discount (%)</label>
        <input type="number" class="form-control" name="discount" min="0" max="100">
    </div>

    <div class="mb-3">
        <label class="form-label">Số lượng</label>
        <input type="number" class="form-control" name="quantity" required min="1">
    </div>

    <div class="mb-3">
        <label class="form-label">Loại sản phẩm</label>
        <select class="form-select" name="product_type" required>
            <option value="normal">Sản phẩm thường</option>
            <option value="flash_sale">Flash Sale</option>
        </select>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Danh mục</label>
        <select name="category_id" class="form-select" required>
            <option value="">-- Chọn danh mục --</option>
            <?php
            $result = $conn->query("SELECT * FROM category");
            while ($row = $result->fetch_assoc()) {
                echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
            }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Hình ảnh</label>
        <input type="file" class="form-control" name="hinh_anh" required>
    </div>

    <button type="submit" class="btn btn-success w-100">➕ Thêm sản phẩm</button>
</form>

</body>
</html>
