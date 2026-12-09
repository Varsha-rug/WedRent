<?php
header('Content-Type: application/json');
include "config.php";

$id = $_GET['id'] ?? '';

if (!$id) {
    echo json_encode(["error" => "No ID provided"]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode($row);
} else {
    echo json_encode(["error" => "Product not found"]);
}

$stmt->close();
$conn->close();
?>
