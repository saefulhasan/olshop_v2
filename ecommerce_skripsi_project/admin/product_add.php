<?php
include '../config/database.php';

if(isset($_POST['simpan'])){

$nama=$_POST['nama'];
$harga=$_POST['harga'];
$stok=$_POST['stok'];
$deskripsi=$_POST['deskripsi'];

$gambar=$_FILES['gambar']['name'];
move_uploaded_file($_FILES['gambar']['tmp_name'],"../uploads/".$gambar);

$conn->query("INSERT INTO products(nama_produk,harga,stok,deskripsi,gambar_produk)
VALUES('$nama','$harga','$stok','$deskripsi','$gambar')");

header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
font-family:'Segoe UI',sans-serif;
}

.container-box{
margin-top:50px;
max-width:600px;
}

.card{
border:none;
border-radius:15px;
box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

.form-control{
border-radius:8px;
}

.btn{
border-radius:8px;
}

</style>

</head>

<body>

<div class="container container-box">

<div class="card p-4">

<h3 class="mb-4">Tambah Produk</h3>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label">Nama Produk</label>
<input class="form-control" name="nama" required>
</div>

<div class="mb-3">
<label class="form-label">Harga</label>
<input class="form-control" name="harga" type="number" required>
</div>

<div class="mb-3">
<label class="form-label">Stok</label>
<input class="form-control" name="stok" type="number" required>
</div>

<div class="mb-3">
<label class="form-label">Deskripsi</label>
<textarea class="form-control" name="deskripsi" rows="3"></textarea>
</div>

<div class="mb-3">
<label class="form-label">Gambar Produk</label>
<input class="form-control" type="file" name="gambar">
</div>

<button class="btn btn-primary" name="simpan">Simpan Produk</button>
<a href="products.php" class="btn btn-secondary">Kembali</a>

</form>

</div>

</div>

</body>
</html>