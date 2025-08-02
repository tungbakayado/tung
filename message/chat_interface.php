<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Chuyển hướng nếu chưa đăng nhập
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Chat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .chat-container { width: 50%; margin: auto; }
        .chat-box { height: 400px; overflow-y: scroll; border: 1px solid #ddd; padding: 10px; }
        .message { padding: 5px 10px; margin-bottom: 5px; border-radius: 10px; max-width: 80%; }
        .sent { background: #007bff; color: #fff; align-self: flex-end; }
        .received { background: #f1f1f1; color: #000; align-self: flex-start; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2 class="text-center">💬 Hệ Thống Chat</h2>
        <div class="chat-container">
            <div class="chat-box d-flex flex-column" id="chatBox"></div>

            <form id="chatForm" class="mt-3">
                <div class="input-group">
                    <input type="text" id="messageInput" class="form-control" placeholder="Nhập tin nhắn..." required>
                    <input type="hidden" id="receiverInput" value="admin"> <!-- Người nhận -->
                    <button type="submit" class="btn btn-primary">Gửi</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            function loadMessages() {
                $.ajax({
                    url: "load_messages.php",
                    type: "GET",
                    dataType: "json",
                    success: function (response) {
                        if (response.status === "success") {
                            $("#chatBox").html("");
                            response.messages.forEach(msg => {
                                let alignClass = (msg.sender_name === "<?php echo $_SESSION['username']; ?>") ? 'sent' : 'received';
                                $("#chatBox").append(`<div class="message ${alignClass}"><strong>${msg.sender_name}:</strong> ${msg.message}</div>`);
                            });
                        }
                    }
                });
            }

            $("#chatForm").submit(function (e) {
                e.preventDefault();
                var message = $("#messageInput").val();
                var receiver = $("#receiverInput").val();

                $.ajax({
                    url: "send_message.php",
                    type: "POST",
                    data: { message: message, receiver: receiver },
                    dataType: "json",
                    success: function (response) {
                        if (response.status === "success") {
                            $("#messageInput").val("");
                            loadMessages();
                        } else {
                            alert(response.message);
                        }
                    }
                });
            });

            loadMessages();
            setInterval(loadMessages, 3000); // Tải lại tin nhắn mỗi 3 giây
        });
    </script>
</body>
</html>
