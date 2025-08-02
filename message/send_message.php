<?php
session_start();
require '../db.php';

if (!isset($_POST['sender_id']) || !isset($_POST['message'])) {
    die("Dữ liệu không hợp lệ.");
}

$sender_id = $_POST['sender_id'];
$admin_id = 1;
$message = trim($_POST['message']);

if ($message === "") {
    die("Tin nhắn không được để trống.");
}

// Lưu tin nhắn vào database
$sql = "INSERT INTO messages (conversation_id, sender_id, receiver_id, message, sent_at, is_admin_response) 
        VALUES ('user_$sender_id', $admin_id, $sender_id, ?, NOW(), 1)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $message);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "Lỗi khi gửi tin nhắn.";
}

$stmt->close();
$conn->close();
?>
