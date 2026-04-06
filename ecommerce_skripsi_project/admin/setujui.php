<?php
include '../config/database.php';

$id = $_GET['id'];

$conn->query("
UPDATE orders 
SET status='Diproses'
WHERE id_order='$id'
");

header("Location: payments.php");