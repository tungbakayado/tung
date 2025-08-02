<?php
session_start();
include '../../db.php';

if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    die("Lỗi: Không tìm thấy mã đơn hàng.");
}

$order_id = intval($_GET['order_id']);

// Lấy thông tin đơn hàng
$sql = "SELECT * FROM orders WHERE order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Lỗi: Đơn hàng không tồn tại.");
}

$order = $result->fetch_assoc();
$total_price = $order['total_price']; // VNPay yêu cầu đơn vị VND * 100

// Cấu hình VNPay
$vnp_TmnCode = "7NJLLQ16"; // Mã Website VNPay
$vnp_HashSecret = "658OGGPMQTM70CKK85WYJQBJ3G03D34L"; // Chuỗi bí mật
$vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html"; // URL sandbox VNPay
$vnp_Returnurl = "http://localhost/du_an/frondend/index/vnpay_return.php"; // Trang nhận kết quả

$vnp_TxnRef = $order_id;
$vnp_Amount = $total_price * 100; // Chuyển đổi thành đơn vị VNPay yêu cầu
$vnp_OrderInfo = "Thanh toán đơn hàng #" . $vnp_TxnRef;
$vnp_IpAddr = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

$inputData = [
    "vnp_Version" => "2.1.0",
    "vnp_TmnCode" => $vnp_TmnCode,
    "vnp_Amount" => $vnp_Amount,
    "vnp_Command" => "pay",
    "vnp_CreateDate" => date('YmdHis'),
    "vnp_CurrCode" => "VND",
    "vnp_IpAddr" => $vnp_IpAddr,
    "vnp_Locale" => "vn",
    "vnp_OrderInfo" => $vnp_OrderInfo,
    "vnp_OrderType" => "billpayment",
    "vnp_ReturnUrl" => $vnp_Returnurl,
    "vnp_TxnRef" => $vnp_TxnRef
];

// Sắp xếp tham số theo thứ tự alphabet
ksort($inputData);

// Tạo chuỗi hash đúng cách
$hashdata = "";
foreach ($inputData as $key => $value) {
    $hashdata .= $key . "=" . $value . "&";
}
$hashdata = rtrim($hashdata, "&"); // Xóa ký tự `&` cuối cùng

// Tạo SecureHash
$vnp_SecureHash = hash_hmac("sha512", $hashdata, $vnp_HashSecret);

// Tạo URL thanh toán
$vnp_Url .= "?" . http_build_query($inputData) . "&vnp_SecureHash=" . $vnp_SecureHash;

// Chuyển hướng đến VNPay
header('Location: ' . $vnp_Url);
exit();
?>
    