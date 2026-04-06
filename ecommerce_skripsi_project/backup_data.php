<?php
include 'config/database.php';

// Fungsi untuk generate ID unik
function generateUniqueId($table, $column, $conn) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    do {
        $id = '';
        for ($i = 0; $i < 4; $i++) {
            $id .= $characters[rand(0, strlen($characters) - 1)];
        }
        $result = $conn->query("SELECT COUNT(*) as count FROM $table WHERE $column = '$id'");
        $count = $result->fetch_assoc()['count'];
    } while ($count > 0);
    return $id;
}

echo "Starting migration to 4-character IDs...\n";

// Backup tables first (optional but recommended)
echo "Creating backup tables...\n";
$conn->query("CREATE TABLE users_backup AS SELECT * FROM users");
$conn->query("CREATE TABLE products_backup AS SELECT * FROM products");
$conn->query("CREATE TABLE cart_backup AS SELECT * FROM cart");
$conn->query("CREATE TABLE orders_backup AS SELECT * FROM orders");

echo "Migration completed! Please run the updated database.sql to recreate tables with new schema.\n";
echo "After recreating tables, run migrate_data.php to convert existing data.\n";
?>