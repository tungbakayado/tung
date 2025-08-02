<?php
session_start();
include 'db.php'; // Kết nối CSDL

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sender = $_SESSION['username']; // Lấy tên người gửi từ session
    $receiver = $_POST['receiver_name'];
    $email = $_POST['email']; // Nếu không cần email, bỏ dòng này
    $message = $_POST['message'];
    $reply_to = $_POST['reply_to'] ?? NULL; // Nếu là phản hồi

    $sql = "INSERT INTO messages (sender_name, receiver_name, email, message, created_at, reply_to) 
            VALUES (?, ?, ?, ?, NOW(), ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $sender, $receiver, $email, $message, $reply_to);
    
    if ($stmt->execute()) {
        echo "Tin nhắn đã gửi!";
    } else {
        echo "Lỗi: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>
