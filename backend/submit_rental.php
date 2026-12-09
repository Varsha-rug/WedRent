<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'] ?? 0;
    $product_id = $_POST['product_id'] ?? 0;
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $function_date = $_POST['function_date'] ?? '';
    $product_name = $_POST['product_name'] ?? '';
    $address = $_POST['address'] ?? '';
    $message = $_POST['message'] ?? '';

    $stmt = $conn->prepare("INSERT INTO rental_enquiries (user_id, product_id, name, email, phone, function_date, product_name, address, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssssss", $user_id, $product_id, $name, $email, $phone, $function_date, $product_name, $address, $message);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Enquiry saved successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error saving enquiry: " . $stmt->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No POST data"]);
}
?>
