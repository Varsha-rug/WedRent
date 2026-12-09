<?php
include "config.php";

header('Content-Type: application/json');

$user_id      = $_POST['user_id'] ?? null;
$product_id   = $_POST['product_id'] ?? null;
$rental_start = $_POST['rental_start'] ?? null;
$rental_end   = $_POST['rental_end'] ?? null;

if (!$user_id || !$product_id) {
    echo json_encode(["status" => "error", "message" => "Invalid request. User or Product missing."]);
    exit;
}

// Check if item already in cart for this user
$check = $conn->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ?");
$check->bind_param("ii", $user_id, $product_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status" => "exists", "message" => "Product already in cart."]);
} else {
    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, rental_start, rental_end) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $user_id, $product_id, $rental_start, $rental_end);
    
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Added to cart successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to add to cart: " . $conn->error]);
    }
}
?>
