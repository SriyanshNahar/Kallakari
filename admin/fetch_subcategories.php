<?php
require '../database/connection.php';

$cid = isset($_GET['cid']) ? (int)$_GET['cid'] : 0;

$q = $conn->query(
    "SELECT id, name 
     FROM categories 
     WHERE parent_id = $cid 
     ORDER BY sort_order ASC, name ASC"
);

echo '<option value="">Select Subcategory</option>';

if ($q) {
    while ($row = $q->fetch_assoc()) {
        echo '<option value="'.$row['id'].'">'.htmlspecialchars($row['name']).'</option>';
    }
}
?>
