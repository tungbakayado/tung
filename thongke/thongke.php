<?php
include '../db.php';



// Xử lý ngày bắt đầu và ngày kết thúc từ form
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Tổng số đơn hàng theo khoảng thời gian
$sql_total_orders = "SELECT COUNT(*) AS total_orders FROM orders WHERE order_date BETWEEN '$start_date' AND '$end_date'";
$result_total_orders = $conn->query($sql_total_orders);
$total_orders = $result_total_orders->fetch_assoc()['total_orders'];

// Tổng doanh thu (đơn hàng đã giao) theo khoảng thời gian
$sql_total_revenue = "SELECT SUM(total_price) AS total_revenue FROM orders WHERE status = 'Delivered' AND order_date BETWEEN '$start_date' AND '$end_date'";
$result_total_revenue = $conn->query($sql_total_revenue);
$total_revenue = $result_total_revenue->fetch_assoc()['total_revenue'];

// Tổng số sản phẩm đã bán theo khoảng thời gian
$sql_total_products = "SELECT SUM(order_detail.quantity) AS total_products 
FROM order_detail 
JOIN orders ON order_detail.order_id = orders.order_id";
$result_total_products = $conn->query($sql_total_products);
$total_products = $result_total_products->fetch_assoc()['total_products'];

// Thống kê đơn hàng theo trạng thái
$sql_status = "SELECT status, COUNT(*) AS count FROM orders WHERE order_date BETWEEN '$start_date' AND '$end_date' GROUP BY status";
$result_status = $conn->query($sql_status);
$order_status = [];
while ($row = $result_status->fetch_assoc()) {
    $order_status[$row['status']] = $row['count'];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../css/style2.css">
    
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h3>ADMIN MENU</h3>
    <a href="../frondend/admin/dashboard.php"><i>🏠</i> Trang chủ</a>
    <a href="../thongke/thongke.php"><i>📊</i> Thống kê</a>
    <a href="../product/danhsach_sanpham.php"><i>📁</i> Quản lý Sản phẩm</a>
    <a href="../donhang/danhsach_donhang.php"><i>🛒</i> Đơn hàng</a>
    <a href="../message/messages.php"><i>💬</i> Tin nhắn</a>
    <a href="../review/reply_review.php"><i>🔔</i> Thông báo <span class="badge bg-warning text-dark">0</span></a>
    <a href="../frondend/admin/logout.php" style="color: #ff4d4f;"><i>🚪</i> Đăng xuất</a>
</div>

<!-- Nội dung chính -->
<div class="container">
    <h2 class="mb-4 text-center">📊 Thống kê Hệ thống</h2>

    <!-- Bộ lọc thời gian -->
    <form method="GET" class="mb-4 text-center">
        <label>Chọn khoảng thời gian:</label>
        <input type="date" name="start_date" value="<?= $start_date ?>">
        <input type="date" name="end_date" value="<?= $end_date ?>">
        <button type="submit" class="btn btn-primary">Lọc</button>
    </form>
    <form action="inpdf.php" method="GET" class="text-center">
    <input type="hidden" name="start_date" value="<?= $start_date ?>">
    <input type="hidden" name="end_date" value="<?= $end_date ?>">
    <button type="submit" class="btn btn-danger">📄 Xuất PDF</button>
</form>


    <div class="row">
        <div class="col-md-4">
            <div class="stat-card bg-primary p-4">
                <i class="stat-icon fas fa-shopping-cart"></i>
                <div>
                    <h4>Tổng đơn hàng</h4>
                    <h2><?= $total_orders ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-success p-4">
                <i class="stat-icon fas fa-dollar-sign"></i>
                <div>
                    <h4>Doanh thu</h4>
                    <h2><?= number_format($total_revenue, 0, ',', '.') ?> VND</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-warning p-4">
                <i class="stat-icon fas fa-box"></i>
                <div>
                    <h4>Sản phẩm đã bán</h4>
                    <h2><?= $total_products ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <h3 class="text-center">📊 Thống kê đơn hàng theo trạng thái</h3>
        <canvas id="orderChart"></canvas>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js"></script>
<script>
    var ctx = document.getElementById('orderChart').getContext('2d');
    var orderChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_keys($order_status)) ?>,
            datasets: [{
                label: 'Số lượng đơn hàng',
                data: <?= json_encode(array_values($order_status)) ?>,
                backgroundColor: ['#ffc107', '#007bff', '#17a2b8', '#28a745', '#dc3545'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

</body>
</html>
