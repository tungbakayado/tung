<?php
session_start();
require '../db.php';

if (!isset($_GET['sender_id'])) {
    die("Không có user nào được chọn để chat.");
}

$sender_id = $_GET['sender_id']; 
$admin_id = 1; 

// Lấy tên người gửi
$sql_user = "SELECT username FROM users WHERE id = $sender_id";
$result_user = $conn->query($sql_user);
$user_name = ($result_user->num_rows > 0) ? $result_user->fetch_assoc()['username'] : "Người dùng";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat với <?= htmlspecialchars($user_name) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="../css/style2.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

       

        .chat-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: white;
            margin: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        #chat-header {
            background: #007bff;
            color: white;
            padding: 15px;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }

        #chat-content {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
            background: #fafafa;
            display: flex;
            flex-direction: column;
        }

        .chat-message {
            margin: 8px 0;
            padding: 10px 15px;
            border-radius: 15px;
            max-width: 75%;
            font-size: 14px;
            word-wrap: break-word;
        }

        .user {
            background: #007bff;
            color: white;
            align-self: flex-start;
            border-bottom-left-radius: 5px;
        }

        .admin {
            background: #ddd;
            color: black;
            align-self: flex-end;
            border-bottom-right-radius: 5px;
        }

        #chat-input-container {
            display: flex;
            padding: 10px;
            background: white;
            border-top: 1px solid #ddd;
        }

        #chat-input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        #send-chat {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            margin-left: 5px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.2s;
        }

        #send-chat:hover {
            background: #0056b3;
        }
        #back-button {
    background: rgba(209, 65, 65, 0.74);
    color: white;
    border: none;
    font-size: 16px;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}

#back-button:hover {
    background: rgba(9, 220, 37, 0.4);
    transform: scale(1.05);
}

    </style>
</head>
<body>

<div class="sidebar">
    <h3>ADMIN MENU</h3>
    <a href="../frondend/admin/dashboard.php">🏠 Trang chủ</a>
    <a href="../thongke/thongke.php">📊 Thống kê</a>
    <a href="../product/danhsach_sanpham.php">📁 Quản lý Sản phẩm</a>
    <a href="../donhang/danhsach_donhang.php">🛒 Đơn hàng</a>
    <a href="messages.php" class="active">💬 Tin nhắn</a>
    <a href="../review/reply_review.php">🔔 Thông báo <span class="badge bg-warning text-dark">0</span></a>
    <a href="../frondend/admin/logout.php" style="color: #ff4d4f;">🚪 Đăng xuất</a>
</div>

<div class="chat-container">
<button id="back-button" onclick="window.location.href='messages.php'">
    ⬅ Quay lại
</button>
    <div id="chat-header">💬 Chat với <?= htmlspecialchars($user_name) ?></div>
    
    <div id="chat-content"></div>

    <div id="chat-input-container">
        <input type="text" id="chat-input" placeholder="Nhập tin nhắn...">
        <button id="send-chat">📩</button>
    </div>
</div>

<script>
    $(document).ready(function () {
        let senderId = <?= $sender_id ?>;
        let chatContent = $("#chat-content");
        let chatInput = $("#chat-input");

        function loadMessages() {
            $.ajax({
                url: "load_messages.php",
                type: "GET",
                data: { sender_id: senderId },
                success: function (data) {
                    chatContent.html(data);
                    chatContent.scrollTop(chatContent[0].scrollHeight);
                }
            });
        }

        $("#send-chat").click(function () {
            let message = chatInput.val().trim();
            if (message === "") return;

            $.post("send_message.php", { sender_id: senderId, message: message }, function (response) {
                if (response === "success") {
                    chatInput.val(""); // Xóa nội dung input
                    loadMessages(); // Load tin nhắn ngay lập tức
                } else {
                    alert("Lỗi khi gửi tin nhắn!");
                }
            });
        });

        chatInput.keypress(function (e) {
            if (e.which === 13) $("#send-chat").click();
        });

        setInterval(loadMessages, 3000);
        loadMessages();
    });
</script>

</body>
</html>
