<?php
include '../db.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; // Ép kiểu để tránh SQL Injection
    $sql = "DELETE FROM product WHERE id = $id";
    mysqli_query($conn, $sql);
}

header("Location: danhsach_sanpham.php");
exit;
?>
