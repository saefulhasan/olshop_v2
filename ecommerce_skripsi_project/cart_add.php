<?php
session_start();
include 'config/database.php';

// cek login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user']['id'];

// ambil dari POST (form)
$id_produk = $_POST['id_produk'];
$jumlah    = $_POST['jumlah'];

// debug kalau kosong
if(!$id_produk){
    die("ID produk tidak ada");
}

// cek produk sudah ada di cart
$cek = $conn->query("
SELECT * FROM cart 
WHERE id_user='$id_user' AND id_produk='$id_produk'
");

if($cek->num_rows > 0){

    // update jumlah
    $conn->query("
    UPDATE cart 
    SET jumlah = jumlah + $jumlah
    WHERE id_user='$id_user' AND id_produk='$id_produk'
    ");

}else{

    // insert baru
    $conn->query("
    INSERT INTO cart (id_user, id_produk, jumlah)
    VALUES ('$id_user','$id_produk','$jumlah')
    ");

}

// redirect
header("Location: cart.php");
exit;
?>