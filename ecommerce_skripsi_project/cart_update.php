<?php
include 'config/database.php';

$id = $_GET['id'];
$action = $_GET['action'];

// ambil data cart
$data = $conn->query("SELECT * FROM cart WHERE id_cart='$id'")->fetch_assoc();

$jumlah = $data['jumlah'];

// tambah
if($action == "plus"){
    $jumlah++;
}

// kurang
if($action == "minus"){
    if($jumlah > 1){
        $jumlah--;
    }
}

// update database
$conn->query("UPDATE cart SET jumlah='$jumlah' WHERE id_cart='$id'");

header("Location: cart.php");
exit;