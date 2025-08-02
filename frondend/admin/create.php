<?php
include '../../db.php'; // Kết nối database

$username = 'admin1';
$password = 'admin1'; // Mật khẩu gốc
$full_name = 'Admin User';

// Mã hóa mật khẩu
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Xóa tài khoản cũ nếu có
$conn->query("DELETE FROM admin WHERE username = '$username'");

$sql = "INSERT INTO admin (username, password, full_name) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $hashed_password, $full_name);

if ($stmt->execute()) {
    echo "Tài khoản admin đã được tạo thành công!";
} else {
    echo "Lỗi: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
