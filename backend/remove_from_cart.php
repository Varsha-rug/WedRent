<?php
include "config.php";

header('Content-Type: application/json');

$cart_id = $_POST['cart_id'] ?? null;

if (!$cart_id) {
    echo json_encode(["status" => "error", "message" => "Cart ID missing."]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
$stmt->bind_param("i", $cart_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Item removed from cart."]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to remove item."]);
}
?>
