<?php
include 'config/database.php';

echo "Checking database schema...\n\n";

// Check orders table structure
$result = $conn->query("DESCRIBE orders");
echo "ORDERS TABLE:\n";
while($row = $result->fetch_assoc()){
    echo "- {$row['Field']}: {$row['Type']} {$row['Key']}\n";
}

echo "\n";

// Check order_detail table structure
$result = $conn->query("DESCRIBE order_detail");
echo "ORDER_DETAIL TABLE:\n";
while($row = $result->fetch_assoc()){
    echo "- {$row['Field']}: {$row['Type']} {$row['Key']}\n";
}

echo "\n";

// Test generateId function
echo "Testing generateId function:\n";
$id = generateId('orders', 'id_order');
echo "Generated ID: $id\n";

// Check if tables have data
$result = $conn->query("SELECT COUNT(*) as count FROM orders");
$count = $result->fetch_assoc()['count'];
echo "Orders count: $count\n";

$result = $conn->query("SELECT COUNT(*) as count FROM order_detail");
$count = $result->fetch_assoc()['count'];
echo "Order detail count: $count\n";
?>