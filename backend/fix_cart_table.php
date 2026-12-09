<?php
$conn = new mysqli("localhost", "root", "", "wedrent");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Fixing 'cart' table...\n";

// Drop the old incomplete table
$conn->query("DROP TABLE IF EXISTS cart");

// Create the correct table
$sql = "CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rental_start DATE,
    rental_end DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";

if ($conn->query($sql)) {
    echo "Cart table recreated successfully with rental dates!\n";
} else {
    echo "Error: " . $conn->error . "\n";
}

$conn->close();
?>
