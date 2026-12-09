<?php
$conn = new mysqli("localhost", "root", "", "wedrent");
$res = $conn->query("DESCRIBE cart");
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
