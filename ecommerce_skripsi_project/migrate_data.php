<?php
include 'config/database.php';

echo "Starting data migration...\n";

// 1. Migrate users table
echo "Migrating users...\n";
$users = $conn->query("SELECT * FROM users_backup");
while($user = $users->fetch_assoc()) {
    $new_id = generateUniqueId('users', 'id', $conn);
    $conn->query("INSERT INTO users (id, nama, email, password, role) VALUES ('$new_id', '".$user['nama']."', '".$user['email']."', '".$user['password']."', '".$user['role']."')");
    echo "User migrated: ".$user['nama']." -> ID: $new_id\n";
}

// 2. Migrate products table
echo "Migrating products...\n";
$products = $conn->query("SELECT * FROM products_backup");
while($product = $products->fetch_assoc()) {
    $new_id = generateUniqueId('products', 'id_produk', $conn);
    $conn->query("INSERT INTO products (id_produk, nama_produk, harga, stok, deskripsi, gambar_produk) VALUES ('$new_id', '".$product['nama_produk']."', '".$product['harga']."', '".$product['stok']."', '".$product['deskripsi']."', '".$product['gambar_produk']."')");
    echo "Product migrated: ".$product['nama_produk']." -> ID: $new_id\n";
}

// 3. Migrate orders table
echo "Migrating orders...\n";
$orders = $conn->query("SELECT * FROM orders_backup");
while($order = $orders->fetch_assoc()) {
    $new_id = generateUniqueId('orders', 'id_order', $conn);
    $conn->query("INSERT INTO orders (id_order, id_user, tanggal_order, total_harga, status, metode_pembayaran, alamat_pengiriman) VALUES ('$new_id', '".$order['id_user']."', '".$order['tanggal_order']."', '".$order['total_harga']."', '".$order['status']."', '".$order['metode_pembayaran']."', '".$order['alamat_pengiriman']."')");
    echo "Order migrated -> ID: $new_id\n";
}

echo "Data migration completed!\n";
echo "You can now delete the backup tables if everything works correctly.\n";
?>