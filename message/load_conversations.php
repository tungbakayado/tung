<?php
session_start();
require '../db.php';

if (!isset($_GET['sender_id'])) {
    die("Không có user nào được chọn để chat.");
}

$sender_id = $_GET['sender_id'];
$admin_id = 1;

$sql_messages = "SELECT * FROM messages 
                 WHERE (sender_id = $sender_id AND receiver_id = $admin_id) 
                    OR (sender_id = $admin_id AND receiver_id = $sender_id) 
                 ORDER BY sent_at ASC";
$result_messages = $conn->query($sql_messages);

if ($result_messages->num_rows > 0) {
    while ($msg = $result_messages->fetch_assoc()) {
        // Nếu là tin nhắn của admin, hiển thị bên trái (class 'admin')
        // Nếu là tin nhắn của khách hàng, hiển thị bên phải (class 'user')
        $message_class = ($msg['sender_id'] == $admin_id) ? 'admin' : 'user';
        $sender_name = ($msg['sender_id'] == $admin_id) ? 'Admin' : 'Bạn';

        echo "<div class='chat-message $message_class'>";
        echo "<strong>$sender_name:</strong> " . htmlspecialchars($msg['message']);
        echo "</div>";
    }
} else {
    echo "<p>Chưa có tin nhắn nào. Hãy bắt đầu cuộc trò chuyện!</p>";
}

echo "<script>$('#chat-content').scrollTop($('#chat-content')[0].scrollHeight);</script>";
?>
