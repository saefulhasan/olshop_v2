<?php
include 'config/database.php';

echo "Checking if bukti_pembayaran column exists...\n";

$result = $conn->query("DESCRIBE orders");
$columns = [];
while($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

if(!in_array('bukti_pembayaran', $columns)) {
    echo "Adding bukti_pembayaran column...\n";
    $alter_query = "ALTER TABLE orders ADD COLUMN bukti_pembayaran VARCHAR(255) AFTER alamat_pengiriman";
    
    if($conn->query($alter_query)) {
        echo "✓ Column added successfully\n";
    } else {
        echo "× Error adding column: " . $conn->error . "\n";
    }
} else {
    echo "✓ bukti_pembayaran column already exists\n";
}

// Show table structure
echo "\nOrders Table Structure:\n";
$result = $conn->query("DESCRIBE orders");
while($row = $result->fetch_assoc()) {
    echo "  - {$row['Field']}: {$row['Type']}\n";
}
?>
