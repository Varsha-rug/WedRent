<?php
include "config.php";

$name     = $_POST['name'] ?? '';
$phone    = $_POST['phone'] ?? '';
$email    = $_POST['email'] ?? '';
$role     = $_POST['role'] ?? '';
$password = $_POST['password'] ?? '';

if ($name == "" || $email == "" || $password == "") {
    echo "missing";
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name, phone, email, password, role)
        VALUES ('$name', '$phone', '$email', '$hashedPassword', '$role')";

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "error";
}
?>