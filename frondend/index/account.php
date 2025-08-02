<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../frondend/index/login.php");
    exit();
}

include '../../db.php'; // Kết nối database

$headerPath = '../giaodien/header2.php';
$footerPath = '../giaodien/footer.php';

$user_id = $_SESSION['user_id'];
$query = "SELECT username, email, phone, address FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $email, $phone, $address);
$stmt->fetch();
$stmt->close();

// Xử lý cập nhật thông tin
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_username = $_POST['username'];
    $new_email = $_POST['email'];
    $new_phone = $_POST['phone'];
    $new_address = $_POST['address'];
    $new_password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    if ($new_password) {
        $query = "UPDATE users SET username=?, email=?, phone=?, address=?, password=? WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssssi", $new_username, $new_email, $new_phone, $new_address, $new_password, $user_id);
    } else {
        $query = "UPDATE users SET username=?, email=?, phone=?, address=? WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssssi", $new_username, $new_email, $new_phone, $new_address, $user_id);
    }

    if ($stmt->execute()) {
        $_SESSION['user_username'] = $new_username;
        echo "<script>alert('Cập nhật thành công!'); window.location.href='account.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi cập nhật thông tin.');</script>";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông Tin Tài Khoản</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
<?php if (file_exists($headerPath)) include_once $headerPath; ?>
<div class="container mt-5">
    <h2 class="text-center">Thông Tin Tài Khoản</h2>
    <form method="POST" class="p-4 border rounded shadow bg-light">
        <div class="mb-3">
            <label for="username" class="form-label">Tên đăng nhập</label>
            <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($username); ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email); ?>" required>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Số điện thoại</label>
            <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($phone); ?>" required>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Địa chỉ</label>
            <input type="text" class="form-control" id="address" name="address" value="<?= htmlspecialchars($address); ?>" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mật khẩu mới (bỏ trống nếu không đổi)</label>
            <input type="password" class="form-control" id="password" name="password">
        </div>

        <button type="submit" class="btn btn-primary w-100">Cập Nhật</button>
    </form>
</div>

<?php if (file_exists($footerPath)) include_once $footerPath; ?>

</body>
</html>
