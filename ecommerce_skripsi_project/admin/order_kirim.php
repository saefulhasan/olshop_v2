<?php
include __DIR__ . '/../config/database.php';

// cek parameter
if(!isset($_GET['id'])){
    header("Location: orders.php");
    exit;
}

$id = intval($_GET['id']);

// optional: cek status dulu (biar lebih rapi alurnya)
$cek = $conn->query("SELECT status FROM orders WHERE id_order = $id");
$data = $cek->fetch_assoc();

if(!$data){
    echo "Order tidak ditemukan";
    exit;
}

// hanya bisa kirim kalau sudah diproses
if(strtolower($data['status']) != 'diproses'){
    echo "Order belum diproses!";
    exit;
}

// update ke dikirim
$update = $conn->query("
UPDATE orders 
SET status = 'dikirim' 
WHERE id_order = $id
");

if($update){
    header("Location: orders.php");
    exit;
}else{
    echo "Gagal update status";
}