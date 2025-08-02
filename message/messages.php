<?php
include '../db.php';
session_start();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Tin nhắn</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style2.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

    <div class="main">
        <h2 class="mt-3">📩 Danh sách Cuộc trò chuyện</h2>
        <table class="table table-striped mt-3" id="messageTable">
            <thead>
                <tr>
                    <th>ID Người Gửi</th>
                    <th>Tên Người Gửi</th>
                    <th>Thời gian gần nhất</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT m.sender_id, u.username AS sender_name, MAX(m.sent_at) as last_time
                        FROM messages m
                        JOIN users u ON m.sender_id = u.id
                        WHERE m.receiver_id = 1 -- Admin ID
                        GROUP BY m.sender_id, u.username
                        ORDER BY last_time DESC";        
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['sender_id']}</td>
                                <td>{$row['sender_name']}</td>
                                <td>{$row['last_time']}</td>
                                <td>
                                    <a href='chat.php?sender_id={$row['sender_id']}' class='btn btn-primary btn-sm'>💬 Xem cuộc trò chuyện</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center'>Không có cuộc trò chuyện nào.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function refreshMessages() {
            $("#messageTable tbody").load("load_conversations.php");
        }
        setInterval(refreshMessages, 5000);
    </script>
</body>
</html>
