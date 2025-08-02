    <?php
    session_start();
    include '../../db.php'; // Kết nối database
    $headerPath = '../giaodien/header2.php';
    $footerPath = '../giaodien/footer.php';
    // Kiểm tra người dùng đã đăng nhập chưa
    if (!isset($_SESSION['user_id'])) {
        echo "<p style='text-align:center; color:red;'>Bạn cần đăng nhập để xem đơn hàng.</p>";
        exit();
    }

    $user_id = $_SESSION['user_id']; // Lấy ID người dùng từ session

    // Truy vấn danh sách đơn hàng của người dùng
    $sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC";
    $result = $conn->query($sql);
    ?>

    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <title>Đơn Hàng Của Bạn</title>
        <link rel="stylesheet" href="../../giaodien/style.css">
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f9f9f9;
            }
            .order-container {
                max-width: 1000px;
                margin: 40px auto;
                padding: 30px;
                background-color: #fff;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }
            h2 {
                text-align: center;
                color: #333;
                margin-bottom: 20px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            th, td {
                padding: 12px;
                text-align: center;
                border: 1px solid #ddd;
            }
            th {
                background-color: #f4f4f4;
                font-weight: bold;
            }
            .status {
                font-weight: bold;
                color: green;
            }
            .btn-detail {
                padding: 8px 12px;
                background-color: blue;
                color: white;
                text-decoration: none;
                border-radius: 5px;
                transition: 0.3s;
            }
            .btn-detail:hover {
                background-color: darkblue;
            }
            .home-btn {
                display: block;
                width: fit-content;
                margin: 20px auto;
                padding: 10px 20px;
                background-color: #28a745;
                color: white;
                text-align: center;
                border-radius: 5px;
                text-decoration: none;
            }
            .home-btn:hover {
                background-color: #218838;
            }
        </style>
    </head>
    <body>
    <?php if (file_exists($headerPath)) include_once $headerPath; ?>
    <div class="order-container">
        <h2>Đơn Hàng Của Bạn</h2>
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Mã Đơn</th>
                        <th>Tổng Tiền</th>
                        <th>Ngày Đặt</th>
                        <th>Địa Chỉ</th>
                        <th>Trạng Thái</th>
                        <th>Hành Động</th>
                        <th>Đánh giá</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $order['order_id'] ?></td>
                            <td><?= number_format($order['total_price'], 0, ',', '.') ?>đ</td>
                            <td><?= date('d/m/Y', strtotime($order['order_date'])) ?></td>
                            <td><?= htmlspecialchars($order['address']) ?></td>
                            <td class="status">
        <?php 
            if ($order['status'] == 'Pending') {
                echo "<span style='color: orange;'>Chờ xử lý</span>";
            } elseif ($order['status'] == 'Processing') {
                echo "<span style='color: blue;'>Đang xử lý</span>";
            } elseif ($order['status'] == 'Delivered') {
                echo "<span style='color: green;'>Đã giao</span>";
            } elseif ($order['status'] == 'Cancelled') {
                echo "<span style='color: red;'>Đã hủy</span>";
            } else {
                echo "<span style='color: gray;'>Không xác định</span>";
            }
        ?>
    </td>
                            <td>
                                <a href="../../donhang/chitiet_user.php?order_id=<?= $order['order_id'] ?>" class="btn-detail">Chi tiết</a>
                                <td>
    <?php if ($order['status'] == 'Delivered'): ?>
        <a href="../../frondend/index/danhgia.php?order_id=<?= $order['order_id'] ?>" class="btn-detail" style="background-color: #ff9800;">
            Đánh giá
        </a>
    <?php else: ?>
        <span style="color: gray;">Chưa thể đánh giá</span>
    <?php endif; ?>
</td>
                            </td>
                
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: red;">Bạn chưa có đơn hàng nào.</p>
        <?php endif; ?>
        
        <a href="../../frondend/index/index.php" class="home-btn">Quay lại Trang Chủ</a>
    </div>
    <?php if (file_exists($footerPath)) include_once $footerPath; ?>
    </body>
    </html>
