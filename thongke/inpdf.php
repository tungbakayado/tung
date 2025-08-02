<?php
require('../fpdf186/fpdf.php'); // Đảm bảo bạn đã tải thư viện FPDF
include '../db.php';

// Lấy dữ liệu từ tham số GET
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');

// Lấy số liệu thống kê
$total_orders = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE order_date BETWEEN '$start_date' AND '$end_date'")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(total_price) AS revenue FROM orders WHERE status = 'Delivered' AND order_date BETWEEN '$start_date' AND '$end_date'")->fetch_assoc()['revenue'];
$total_products = $conn->query("SELECT SUM(order_detail.quantity) AS total FROM order_detail JOIN orders ON order_detail.order_id = orders.order_id")->fetch_assoc()['total'];

// Lấy danh sách đơn hàng theo trạng thái
$result_status = $conn->query("SELECT status, COUNT(*) AS count FROM orders WHERE order_date BETWEEN '$start_date' AND '$end_date' GROUP BY status");
$order_status = [];
while ($row = $result_status->fetch_assoc()) {
    $order_status[$row['status']] = $row['count'];
}

// Tạo file PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(190, 10, 'Bao cao thong ke', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(190, 10, "Thoi gian: $start_date - $end_date", 0, 1, 'C');

$pdf->Ln(5);
$pdf->Cell(100, 10, "Tong don hang: $total_orders", 0, 1);
$pdf->Cell(100, 10, "Doanh thu: " . number_format($total_revenue, 0, ',', '.') . " VND", 0, 1);
$pdf->Cell(100, 10, "So san pham da ban: $total_products", 0, 1);

$pdf->Ln(5);
$pdf->Cell(190, 10, 'Thong ke don hang theo trang thai:', 0, 1);
foreach ($order_status as $status => $count) {
    $pdf->Cell(100, 10, "$status: $count", 0, 1);
}

$pdf->Output('D', 'ThongKe.pdf'); // Xuất PDF và tải về
exit;