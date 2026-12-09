<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "backend/config.php";

echo "Products count before: ";
$res = $conn->query("SELECT COUNT(*) as c FROM products WHERE category='sherwani'");
$row = $res->fetch_assoc();
echo $row['c'] . "<br>";

$idsToDelete = [91,92,93,94,95,96,97,98,99,100, 161,162,163,164,165,166,167,168,169,170, 231,232,233,234,235,236,237,238,239,240];
$sql = "DELETE FROM products WHERE id IN (" . implode(",", $idsToDelete) . ")";
$conn->query($sql);

echo "Deleted duplicate specific IDs. Rows affected: " . $conn->affected_rows . "<br>";

// Also try deleting ANY sherwani > 30 and <= 250 just to be safe:
$sql2 = "DELETE FROM products WHERE category='sherwani' AND id > 30";
$conn->query($sql2);
echo "General cleanup > 30 rows affected: " . $conn->affected_rows . "<br>";

echo "Products count after: ";
$res = $conn->query("SELECT COUNT(*) as c FROM products WHERE category='sherwani'");
$row = $res->fetch_assoc();
echo $row['c'] . "<br>";
?>
