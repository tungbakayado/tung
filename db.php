<?php
$servername = "localhost";
$username = "root"; // hoặc user khác nếu bạn đặt
$password = "";     // nếu có password thì điền
$database = "storebp"; // tên database của bạn

$conn = new mysqli($servername, $username, $password, $database);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
