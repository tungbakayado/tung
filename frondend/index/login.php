<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../../db.php';

$thongbao = '';

// Xử lý đăng ký
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'register') {
    $username = $_POST['username'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $phone = $_POST['phone']; // Lấy số điện thoại từ form
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Kiểm tra email tồn tại chưa
    $check_query = "SELECT * FROM users WHERE email = '$email'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $thongbao = "Email đã được sử dụng!";
    } else {
        $insert = "INSERT INTO users (username, address, email, phone, password, created_at) 
                   VALUES ('$username', '$address', '$email', '$phone', '$password', NOW())";
        if (mysqli_query($conn, $insert)) {
            header("Location: login.php?success=1");
            exit();
        } else {
            $thongbao = "Lỗi: " . mysqli_error($conn);
        }
    }
}

// Xử lý đăng nhập
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_username'] = $user['username'];
            header("Location: ../../frondend/index/index.php");
            exit();
        } else {
            $thongbao = "Mật khẩu không đúng!";
        }
    } else {
        $thongbao = "Email không tồn tại!";
    }
}
?>

<?php include '../giaodien/header2.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register</title>
    <link rel="stylesheet" href="../../css/style3.css">
    <style>
        #toast-success {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #4CAF50;
            color: white;
            padding: 16px 24px;
            border-radius: 8px;
            z-index: 9999;
            font-size: 16px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<!-- THÔNG BÁO ĐĂNG KÝ THÀNH CÔNG -->
<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <div id="toast-success">
        ✅ Đăng ký thành công! Vui lòng đăng nhập.
    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast-success');
            if (toast) toast.style.display = 'none';
        }, 4000);
    </script>
<?php endif; ?>

<!-- Thông báo lỗi -->
<?php if ($thongbao != ''): ?>
    <div style="color: red; text-align: center; margin-top: 10px;"><?php echo $thongbao; ?></div>
<?php endif; ?>

<div class="main-login-container">
    <div class="container <?php if(isset($_POST['action']) && $_POST['action'] === 'register') echo 'right-panel-active'; ?>" id="container">

        <!-- Đăng ký -->
        <div class="form-container sign-up-container">
            <form method="POST">
                <h1>Tạo tài khoản</h1>
                <input type="text" name="username" placeholder="Họ tên" required />
                <input type="text" name="address" placeholder="Địa chỉ" required />
                <input type="email" name="email" placeholder="Email" required />
                <input type="text" name="phone" placeholder="Số điện thoại" required />
                <input type="password" name="password" placeholder="Mật khẩu" required />
                <input type="hidden" name="action" value="register" />
                <button type="submit">Đăng ký</button>
            </form>
        </div>

        <!-- Đăng nhập -->
        <div class="form-container sign-in-container">
            <form method="POST">
                <h1>Đăng nhập</h1>
                <input type="email" name="email" placeholder="Email" required />
                <input type="password" name="password" placeholder="Mật khẩu" required />
                <input type="hidden" name="action" value="login" />
                <button type="submit">Đăng nhập</button>
                <div class="forgot-password" style="margin-top: 10px;">
                    <a href="#">Quên mật khẩu?</a>
                </div>
            </form>
        </div>

        <!-- Overlay hiệu ứng chuyển form -->
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Chào mừng bạn quay lại!</h1>
                    <p>Đăng nhập để tiếp tục mua sắm</p>
                    <button class="ghost" id="signIn">Đăng nhập</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Xin chào, bạn mới!</h1>
                    <p>Điền thông tin để bắt đầu hành trình mua sắm</p>
                    <button class="ghost" id="signUp">Đăng ký</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const signUpButton = document.getElementById("signUp");
    const signInButton = document.getElementById("signIn");
    const container = document.getElementById("container");

    signUpButton?.addEventListener("click", () => {
        container.classList.add("right-panel-active");
    });

    signInButton?.addEventListener("click", () => {
        container.classList.remove("right-panel-active");
    });
</script>

<?php include '../giaodien/footer.php'; ?>
</body>
</html>
