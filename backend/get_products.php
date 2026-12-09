<?php
header('Content-Type: application/json');
include "config.php";

$category = $_GET['category'] ?? '';
$sort     = $_GET['sort'] ?? '';
$min_price = $_GET['min_price'] ?? null;
$max_price = $_GET['max_price'] ?? null;

$sql = "SELECT * FROM products";
$whereClauses = [];
$params = [];
$types = "";

if ($category) {
    $whereClauses[] = "category = ?";
    $params[] = $category;
    $types .= "s";
}

if ($min_price !== null && $min_price !== '') {
    $whereClauses[] = "price >= ?";
    $params[] = (int)$min_price;
    $types .= "i";
}

if ($max_price !== null && $max_price !== '') {
    $whereClauses[] = "price <= ?";
    $params[] = (int)$max_price;
    $types .= "i";
}

if (!empty($whereClauses)) {
    $sql .= " WHERE " . implode(" AND ", $whereClauses);
}

// Sorting logic
if ($sort === 'price_low') {
    $sql .= " ORDER BY price ASC";
} elseif ($sort === 'price_high') {
    $sql .= " ORDER BY price DESC";
} elseif ($sort === 'popularity') {
    $sql .= " ORDER BY id DESC"; // Default for pop
}

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode($products);
$stmt->close();
$conn->close();
?>
