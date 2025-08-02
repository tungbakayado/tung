<?php
session_start();

// Hủy tất cả session
$_SESSION = [];
session_destroy();

// Chuyển hướng về trang chủ sau khi đăng xuất
header("Location: ../../frondend/index/index.php");
exit();
