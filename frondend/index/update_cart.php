<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["product_id"], $_POST["quantity"])) {
    $product_id = $_POST["product_id"];
    $new_quantity = intval($_POST["quantity"]);

    if ($new_quantity > 0) {
        $_SESSION["cart"][$product_id]["quantity"] = $new_quantity;
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Số lượng không hợp lệ"]);
    }
}
?>
