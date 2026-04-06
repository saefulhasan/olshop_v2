<?php
include 'config/database.php';

$id = $_GET['id'];

$conn->query("DELETE FROM cart WHERE id_cart='$id'");

header("Location: cart.php");
exit;