<?php
include 'config/database.php';

// Test generateId function
echo "Testing generateId function...\n";

for($i = 1; $i <= 5; $i++) {
    $id = generateId('orders', 'id_order');
    echo "Generated ID $i: $id\n";
    
    // Check if ID exists
    $check = $conn->query("SELECT COUNT(*) as cnt FROM orders WHERE id_order = '" . $conn->real_escape_string($id) . "'");
    $result = $check->fetch_assoc();
    echo "  - Exists in DB: " . ($result['cnt'] > 0 ? 'YES' : 'NO') . "\n";
}

echo "\n--- Database Info ---\n";

// Check table structure
echo "Orders Table:\n";
$result = $conn->query("DESCRIBE orders");
while($row = $result->fetch_assoc()) {
    echo "  {$row['Field']}: {$row['Type']}\n";
}

// Check data in orders table
echo "\nOrders Data:\n";
$result = $conn->query("SELECT COUNT(*) as cnt FROM orders");
$row = $result->fetch_assoc();
echo "  Total orders: " . $row['cnt'] . "\n";

// List last 5 orders
$result = $conn->query("SELECT id_order, id_user, status FROM orders ORDER BY tanggal_order DESC LIMIT 5");
while($row = $result->fetch_assoc()) {
    echo "  - ID: {$row['id_order']}, User: {$row['id_user']}, Status: {$row['status']}\n";
}
?>
