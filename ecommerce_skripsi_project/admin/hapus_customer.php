<?php
include '../config/koneksi.php';

$id = $_GET['id'];

$conn->query("DELETE FROM users WHERE id='$id'");

header("Location: customers.php");