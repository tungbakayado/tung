<?php
// Chỉ khởi động session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kết nối CSDL
include $_SERVER['DOCUMENT_ROOT'] . "/du_an/db.php";

// Kiểm tra quyền admin
if (!isset($_SESSION['admin_id'])) {
    echo "Bạn không có quyền thực hiện hành động này.";
    exit;
}

// Xử lý phản hồi đánh giá
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_id'], $_POST['reply'])) {
    $review_id = intval($_POST['review_id']);
    $reply = trim($_POST['reply']);
    $admin_id = $_SESSION['admin_id'];

    if (!empty($reply)) {
        $sql = "INSERT INTO review_replies (review_id, admin_id, reply, created_at) VALUES (?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
            die("Lỗi chuẩn bị truy vấn: " . $conn->error);
        }

        $stmt->bind_param("iis", $review_id, $admin_id, $reply);

        if ($stmt->execute()) {
            header("Location: reply_review.php#review-$review_id"); // Sau khi phản hồi, cuộn xuống review đó
            exit;
        } else {
            echo "Lỗi khi gửi phản hồi: " . $stmt->error;
        }
    } else {
        echo "Nội dung phản hồi không được để trống.";
    }
}

// Lấy danh sách đánh giá từ CSDL
$sql = "SELECT r.id, r.user_id, r.product_id, r.rating, r.comment, r.created_at, u.username,
               (SELECT reply FROM review_replies WHERE review_id = r.id LIMIT 1) AS admin_reply
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        ORDER BY r.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đánh giá</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style2.css">
    <style>
        .reply-form { display: none; } /* Ẩn form phản hồi mặc định */
        .replied { color: green; font-weight: bold; } /* Màu xanh cho "Đã phản hồi" */
        .not-replied { color: red; font-weight: bold; } /* Màu đỏ cho "Chưa phản hồi" */
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h3>ADMIN MENU</h3>
    <a href="../frondend/admin/dashboard.php">🏠 Trang chủ</a>
    <a href="../thongke/thongke.php">📊 Thống kê</a>
    <a href="../product/danhsach_sanpham.php">📁 Quản lý Sản phẩm</a>
    <a href="../donhang/danhsach_donhang.php">🛒 Đơn hàng</a>
    <a href="../message/messages.php">💬 Tin nhắn</a>
    <a href="../review/reply_review.php">🔔 Thông báo <span class="badge bg-warning text-dark">0</span></a>
    <a href="../frondend/admin/logout.php" style="color: #ff4d4f;">🚪 Đăng xuất</a>
</div>

<!-- Danh sách đánh giá -->
<div class="container mt-5">
    <h2 class="mb-4">Quản lý đánh giá</h2>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card mb-3" id="review-<?= $row['id'] ?>">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($row['username']) ?> (⭐ <?= $row['rating'] ?>/5)</h5>
                <p class="card-text"><?= htmlspecialchars($row['comment']) ?></p>
                <p><small class="text-muted">Ngày: <?= $row['created_at'] ?></small></p>

                <!-- Kiểm tra đã có phản hồi hay chưa -->
                <?php if ($row['admin_reply']): ?>
                    <p class="replied">✅ Đã phản hồi</p>
                    <div class="alert alert-info">
                        <strong>Phản hồi của Admin:</strong> <?= htmlspecialchars($row['admin_reply']) ?>
                    </div>
                <?php else: ?>
                    <p class="not-replied">❌ Chưa phản hồi</p>
                    <!-- Nút Phản hồi -->
                    <button class="btn btn-sm btn-outline-primary" onclick="toggleReplyForm(<?= $row['id'] ?>)">Phản hồi</button>

                    <!-- Form phản hồi (Ẩn mặc định) -->
                    <form action="reply_review.php" method="POST" class="reply-form mt-3" id="reply-form-<?= $row['id'] ?>">
                        <input type="hidden" name="review_id" value="<?= $row['id'] ?>">
                        <textarea name="reply" class="form-control" rows="2" placeholder="Nhập phản hồi..." required></textarea>
                        <button type="submit" class="btn btn-primary mt-2">Gửi phản hồi</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<script>
// Ẩn/Hiện form phản hồi khi nhấn vào nút "Phản hồi"
function toggleReplyForm(reviewId) {
    let form = document.getElementById('reply-form-' + reviewId);
    form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
