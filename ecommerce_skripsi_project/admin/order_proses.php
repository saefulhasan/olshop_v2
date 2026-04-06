<?php
include __DIR__ . '/../config/database.php';

// CEK ID
if(!isset($_GET['id'])){
    header("Location: orders.php");
    exit;
}

$id = intval($_GET['id']);

// UPDATE STATUS
$update = $conn->query("
UPDATE orders 
SET status = 'diproses' 
WHERE id_order = $id
");

if($update){
    // redirect balik
    header("Location: orders.php");
    exit;
}else{
    echo "Gagal update status";
}