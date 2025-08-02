<?php
session_start();
require '../giaodien/header2.php'; // Gọi footer 
require '../../db.php'; // Kết nối database

if (!isset($_SESSION['user_id'])) {
    echo "Vui lòng đăng nhập để chat với Admin.";
    exit;
}

$current_user_id = $_SESSION['user_id']; // ID của người dùng
$admin_id = 1; // Giả sử Admin có ID là 1
$conversation_id = "user_$current_user_id"; // ID cuộc trò chuyện

$sql_messages = "SELECT * FROM messages 
                 WHERE conversation_id = '$conversation_id' 
                 ORDER BY sent_at ASC";
$result_messages = $conn->query($sql_messages);
?><!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hỗ trợ khách hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        #chat-box {
            max-width: 400px;
            margin: 20px auto;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        #chat-header {
            background: #007bff;
            color: #fff;
            padding: 10px;
            text-align: center;
            font-weight: bold;
        }
        #chat-content {
            height: 300px;
            overflow-y: auto;
            padding: 10px;
            background: #f8f9fa;
            display: flex;
            flex-direction: column;
        }
        .message {
            padding: 8px 12px;
            border-radius: 20px;
            margin: 5px 0;
            max-width: 75%;
        }
        .user-message {
            background: #007bff;
            color: white;
            align-self: flex-end;
            text-align: right;
        }
        .admin-message {
            background: #ddd;
            align-self: flex-start;
        }
        #chat-input-container {
            display: flex;
            padding: 10px;
            border-top: 1px solid #ddd;
            background: #fff;
        }
        #chat-input {
            flex: 1;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 20px;
            outline: none;
        }
        #send-chat {
            margin-left: 8px;
            padding: 8px 15px;
            border: none;
            background: #007bff;
            color: #fff;
            border-radius: 20px;
            cursor: pointer;
        }
        .message {
    padding: 8px 12px;
    border-radius: 20px;
    margin: 5px 0;
    max-width: 80%;
    word-wrap: break-word;
}

.user-message {
    background: #007bff;
    color: white;
    align-self: flex-end;
    text-align: right;
}

.admin-message {
    background: #ddd;
    color: black;
    align-self: flex-start;
    text-align: left;
}

    </style>
</head>
<body>
    <div id="chat-box">
        <div id="chat-header">💬 Chat với Admin</div>
        <div id="chat-content">
            <?php while ($row = $result_messages->fetch_assoc()): ?>
                <div class="message <?php echo ($row['sender_id'] == $current_user_id) ? 'user-message' : 'admin-message'; ?>">
                    <?php echo htmlspecialchars($row['message']); ?>
                </div>
            <?php endwhile; ?>
        </div>
        <div id="chat-input-container">
            <input type="text" id="chat-input" class="form-control" placeholder="Nhập tin nhắn...">
            <button id="send-chat" class="btn btn-primary">📩</button>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        let chatInput = document.getElementById("chat-input");
        let sendChat = document.getElementById("send-chat");
        let chatContent = document.getElementById("chat-content");
    
        sendChat.addEventListener("click", function() {
            let message = chatInput.value.trim();
            if (message !== "") {
                sendMessage(message);
                chatInput.value = "";
            }
        });
    
        chatInput.addEventListener("keypress", function(event) {
            if (event.key === "Enter") {
                sendChat.click();
            }
        });
    
        function sendMessage(message) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "send_message.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    if (xhr.responseText === "success") {
                        loadMessages();
                    } else {
                        alert("Lỗi khi gửi tin nhắn!");
                    }
                }
            };
            xhr.send("message=" + encodeURIComponent(message));
        }
    
        function loadMessages() {
            let xhr = new XMLHttpRequest();
            xhr.open("GET", "load_messages.php", true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    chatContent.innerHTML = xhr.responseText;
                    chatContent.scrollTop = chatContent.scrollHeight;
                }
            };
            xhr.send();
        }
    
        setInterval(loadMessages, 3000);
    });
    </script>
<?php require '../giaodien/footer.php'; ?>  
</body>
</html>
