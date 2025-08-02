<?php
session_start();
include '../db.php'; // Kết nối CSDL

$user = $_SESSION['username'];
$sql = "SELECT * FROM messages WHERE receiver_name = ? OR sender_name = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $user, $user);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    echo "<div>";
    echo "<b>" . $row['sender_name'] . "</b>: " . $row['message'] . "<br>";
    echo "<small>" . $row['created_at'] . "</small>";
    
    // Nếu có `reply_to`, hiển thị tin nhắn cha
    if ($row['reply_to']) {
        $reply_sql = "SELECT message FROM messages WHERE id = ?";
        $reply_stmt = $conn->prepare($reply_sql);
        $reply_stmt->bind_param("i", $row['reply_to']);
        $reply_stmt->execute();
        $reply_result = $reply_stmt->get_result();
        if ($reply_row = $reply_result->fetch_assoc()) {
            echo "<br><i>Trả lời: " . $reply_row['message'] . "</i>";
        }
        $reply_stmt->close();
    }
    
    echo "</div><hr>";
}

$stmt->close();
$conn->close();
?>
