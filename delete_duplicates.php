<?php
include "backend/config.php";
$sql = "DELETE t1 FROM products t1 INNER JOIN products t2 WHERE t1.id > t2.id AND t1.category = t2.category AND t1.name = t2.name";
if ($conn->query($sql) === TRUE) {
    echo "Deleted duplicates successfully. Rows affected: " . $conn->affected_rows;
} else {
    echo "Error deleting: " . $conn->error;
}
?>
