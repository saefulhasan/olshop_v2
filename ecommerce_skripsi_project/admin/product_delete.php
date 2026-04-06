
<?php
include '../config/database.php';

$id=$_GET['id'];

$conn->query("DELETE FROM products WHERE id_produk='$id'");

header("Location: products.php");
?>
