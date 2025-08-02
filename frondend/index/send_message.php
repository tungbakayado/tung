<?php
session_start();
require '../../db.php';

if (!isset($_SESSION['user_id'])) {
    echo "error";
    exit;
}

$current_user_id = $_SESSION['user_id'];
$admin_id = 1; // Giả sử Admin có ID là 1
$conversation_id = "user_$current_user_id";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = trim($_POST['message']);
    if (!empty($message)) {
        $stmt = $conn->prepare("INSERT INTO messages (conversation_id, sender_id, receiver_id, message, is_admin_response) 
                                VALUES (?, ?, ?, ?, 0)");
        $stmt->bind_param("siis", $conversation_id, $current_user_id, $admin_id, $message);
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "error";
        }
    }
}
?>
