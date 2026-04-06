<?php
include __DIR__ . '/../config/database.php';

$id = $_GET['id'];

// ambil data produk
$p = $conn->query("SELECT * FROM products WHERE id_produk='$id'")->fetch_assoc();

if(isset($_POST['update'])){

$nama  = $_POST['nama'];
$harga = $_POST['harga'];
$stok  = $_POST['stok'];
$desc  = $_POST['deskripsi'];

$gambar_lama = $p['gambar_produk'];

// cek apakah upload gambar baru
if($_FILES['gambar']['name'] != ''){

    $file = $_FILES['gambar']['name'];
    $tmp  = $_FILES['gambar']['tmp_name'];

    $nama_file = time() . "_" . $file;

    move_uploaded_file($tmp, "../uploads/" . $nama_file);

    // hapus gambar lama (optional)
    if(file_exists("../uploads/".$gambar_lama)){
        unlink("../uploads/".$gambar_lama);
    }

}else{
    $nama_file = $gambar_lama;
}

// update database
$conn->query("
UPDATE products SET 
nama_produk='$nama',
harga='$harga',
stok='$stok',
deskripsi='$desc',
gambar_produk='$nama_file'
WHERE id_produk='$id'
");

header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f6f7fb;
    font-family:'Poppins', sans-serif;
}

.card{
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

.preview{
    width:120px;
    border-radius:10px;
    margin-bottom:10px;
}
</style>

</head>

<body>

<div class="container mt-5">

<div class="card p-4">

<h4>Edit Produk</h4>

<form method="POST" enctype="multipart/form-data">

<label>Nama Produk</label>
<input type="text" name="nama" class="form-control mb-3" 
value="<?= $p['nama_produk']; ?>">

<label>Harga</label>
<input type="number" name="harga" class="form-control mb-3" 
value="<?= $p['harga']; ?>">

<label>Stok</label>
<input type="number" name="stok" class="form-control mb-3" 
value="<?= $p['stok']; ?>">

<label>Deskripsi</label>
<textarea name="deskripsi" class="form-control mb-3"><?= $p['deskripsi']; ?></textarea>

<label>Gambar Saat Ini</label><br>
<img src="../uploads/<?= $p['gambar_produk']; ?>" class="preview">

<label>Ganti Gambar</label>
<input type="file" name="gambar" class="form-control mb-3">

<button name="update" class="btn btn-warning">
Update Produk
</button>

</form>

</div>

</div>

</body>
</html>