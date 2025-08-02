
<?php
session_start();
include '../../db.php';

// Kiểm tra nếu người dùng chưa đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo "<p style='color: red; text-align: center;'>Bạn cần đăng nhập để đánh giá.</p>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = trim($_POST['comment']);
    
    // Kiểm tra dữ liệu đầu vào
    if ($rating < 1 || $rating > 5 || empty($comment)) {
        echo "<p style='color: red; text-align: center;'>Vui lòng nhập đánh giá hợp lệ.</p>";
        exit();
    }
    
    // Kiểm tra xem người dùng đã đánh giá sản phẩm này chưa
    $check_sql = "SELECT id FROM reviews WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "<p style='color: red; text-align: center;'>Bạn đã đánh giá sản phẩm này trước đó.</p>";
        exit();
    }
    
    // Thêm đánh giá vào cơ sở dữ liệu
    $sql = "INSERT INTO reviews (user_id, product_id, rating, comment, created_at) VALUES (?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiis", $user_id, $product_id, $rating, $comment);
    
    if ($stmt->execute()) {
        echo "<p style='color: green; text-align: center;'>Đánh giá của bạn đã được gửi thành công!</p>";
    } else {
        echo "<p style='color: red; text-align: center;'>Có lỗi xảy ra. Vui lòng thử lại sau.</p>";
    }
    
    $stmt->close();
    $conn->close();
}
?>

<a href="../../frondend/index/index.php" class="btn btn-secondary w-100 mt-3">Quay lại Trang Chủ</a>
