<?php
include '../db.php';

if (isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];

    // Danh sách trạng thái hợp lệ
    $valid_statuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

    if (!in_array($new_status, $valid_statuses)) {
        echo "Trạng thái không hợp lệ!";
        exit;
    }

    // Cập nhật trạng thái đơn hàng trong bảng 'orders'
    $sql_update_status = "UPDATE orders SET status = ? WHERE order_id = ?";
    $stmt = $conn->prepare($sql_update_status);
    $stmt->bind_param("si", $new_status, $order_id);

    if ($stmt->execute()) {
        echo "success";

        // Nếu đơn hàng đã được giao thành công, trừ số lượng sản phẩm trong kho
        if ($new_status == 'Delivered') {
            // Lấy danh sách sản phẩm từ bảng order_detail
            $sql_items = "SELECT product_id, quantity FROM order_detail WHERE order_id = ?";
            $stmt_items = $conn->prepare($sql_items);
            $stmt_items->bind_param("i", $order_id);
            $stmt_items->execute();
            $result_items = $stmt_items->get_result();

            while ($row = $result_items->fetch_assoc()) {
                $product_id = $row['product_id']; // ID sản phẩm
                $quantity = $row['quantity']; // Số lượng sản phẩm trong đơn hàng

                // Trừ số lượng sản phẩm trong bảng `product`
                $update_stock = "UPDATE product SET quantity = quantity - ? WHERE id = ?";
                $stmt_update = $conn->prepare($update_stock);
                $stmt_update->bind_param("ii", $quantity, $product_id);
                $stmt_update->execute();
            }

            $stmt_items->close();
        }
    } else {
        echo "Lỗi khi cập nhật: " . $conn->error;
    }

    $stmt->close();
}
?>
