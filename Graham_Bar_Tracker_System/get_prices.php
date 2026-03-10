<?php
include 'db.php';
header('Content-Type: application/json');

// Get the latest price for EVERY item in inventory
$query = "SELECT i.ItemName, COALESCE(ph.NewPrice, 0) as NewPrice 
          FROM inventory i
          LEFT JOIN pricehistory ph ON i.InventoryID = ph.InventoryID
          AND ph.PriceHistoryID = (
              SELECT MAX(ph2.PriceHistoryID) 
              FROM pricehistory ph2 
              WHERE ph2.InventoryID = i.InventoryID
          )";

$res = mysqli_query($conn, $query);
$prices = [];

if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        // Trim names to prevent whitespace mismatch errors
        $prices[trim($row['ItemName'])] = (float) $row['NewPrice'];
    }
}
echo json_encode($prices);
?>