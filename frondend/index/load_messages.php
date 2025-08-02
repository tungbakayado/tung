<?php
session_start();
require '../../db.php';

if (!isset($_SESSION['user_id'])) {
    exit;
}

$current_user_id = $_SESSION['user_id'];
$conversation_id = "user_$current_user_id";

$sql = "SELECT * FROM messages WHERE conversation_id = '$conversation_id' ORDER BY sent_at ASC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $sender = $row['sender_id'] == $current_user_id ? 'user' : 'admin';
    $message = htmlspecialchars($row['message']); 

    if ($sender === 'user') {
        echo "<div class='message user-message'><strong>Bạn:</strong> $message</div>";
    } else {
        echo "<div class='message admin-message'><strong>Admin:</strong> $message</div>";
    }
}
?>
