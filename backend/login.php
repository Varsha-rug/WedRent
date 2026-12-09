<?php
include "config.php";

$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(["status" => "invalid", "message" => "Fields are empty"]);
    exit;
}

// Use prepared statements for security
$stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        unset($user['password']); // Don't send password back
        echo json_encode(["status" => "success", "user" => $user]);
    } else {
        echo json_encode(["status" => "invalid", "message" => "Incorrect password"]);
    }
} else {
    echo json_encode(["status" => "invalid", "message" => "User not found"]);
}
?>