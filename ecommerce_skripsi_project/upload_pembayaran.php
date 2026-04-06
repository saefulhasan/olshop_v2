<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

// cek login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id_order = $_GET['id'];

// ambil data order
$order = $conn->query("SELECT * FROM orders WHERE id_order='$id_order'")->fetch_assoc();

if(!$order){
    echo "Order tidak ditemukan";
    exit;
}

// ambil detail order
$detail = $conn->query("
    SELECT order_detail.*, products.nama_produk, products.gambar_produk
    FROM order_detail
    JOIN products ON order_detail.id_produk = products.id_produk
    WHERE order_detail.id_order='$id_order'
");
?>

<style>

.upload-card{
    background:white;
    border-radius:16px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    margin-bottom:20px;
}

.order-info{
    background:#f9fafb;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

.order-info h6{
    font-weight:600;
    margin-bottom:10px;
}

.product-item{
    display:flex;
    align-items:center;
    gap:15px;
    border-bottom:1px solid #e5e7eb;
    padding:10px 0;
    margin-bottom:10px;
}

.product-item:last-child{
    border-bottom:none;
}

.product-img{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
}

.btn-upload{
    background:#ee4d2d;
    border:none;
    border-radius:10px;
    color:white;
    padding:10px 20px;
    font-weight:600;
}

.btn-upload:hover{
    background:#d84325;
    color:white;
}

.file-input{
    position:relative;
    overflow:hidden;
    display:inline-block;
}

.file-input input[type=file]{
    position:absolute;
    left:-9999px;
}

.file-label{
    display:inline-block;
    padding:10px 20px;
    background:#f3f4f6;
    border:2px dashed #e5e7eb;
    border-radius:8px;
    cursor:pointer;
    transition:all 0.3s;
}

.file-label:hover{
    background:#e5e7eb;
    border-color:#d1d5db;
}

.file-name{
    margin-top:10px;
    color:#6b7280;
    font-size:14px;
}

.success-msg{
    background:#d1fae5;
    color:#065f46;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    border-left:4px solid #10b981;
}

.total{
    color:#ee4d2d;
    font-size:20px;
    font-weight:700;
}

</style>

<div class="container mt-5">

<div class="upload-card">

<h4 class="mb-4">📤 Upload Bukti Pembayaran</h4>

<!-- ORDER INFO -->
<div class="order-info">
<h6>Informasi Pesanan</h6>

<div class="row">
<div class="col-md-6">
<strong>ID Pesanan:</strong> #<?= $order['id_order'] ?><br>
<strong>Total Pembayaran:</strong> <span class="total">Rp <?= number_format($order['total_harga']); ?></span>
</div>
<div class="col-md-6">
<strong>Metode Pembayaran:</strong> <?= $order['metode_pembayaran'] ?><br>
<strong>Status:</strong> <span class="badge bg-warning text-dark"><?= $order['status'] ?></span>
</div>
</div>
</div>

<!-- PRODUK -->
<div class="order-info">
<h6>Detail Produk</h6>

<?php while($item = $detail->fetch_assoc()): ?>
<div class="product-item">
<img src="uploads/<?= $item['gambar_produk']; ?>" class="product-img">

<div class="flex-grow-1">
<strong><?= $item['nama_produk']; ?></strong><br>
<span>Qty: <?= $item['qty'] ?> x Rp <?= number_format($item['harga']); ?></span><br>
<small class="text-muted">Subtotal: Rp <?= number_format($item['qty'] * $item['harga']); ?></small>
</div>
</div>
<?php endwhile; ?>

</div>

<!-- UPLOAD FORM -->
<form method="POST" enctype="multipart/form-data">

<div class="mb-4">
<label class="form-label fw-600">Bukti Transfer/Pembayaran</label>

<div class="file-input">
<input type="file" name="bukti" id="bukti" accept="image/png,image/jpeg,image/jpg" required onchange="updateFileName()">
<label for="bukti" class="file-label">
📷 Klik di sini untuk memilih file
</label>
</div>

<div class="file-name" id="fileName">
<small>File PNG/JPG (max 5MB)</small>
</div>
</div>

<img id="preview" style="max-width:100%; border-radius:10px; margin-bottom:20px; display:none;">

<button type="submit" name="upload" class="btn btn-upload w-100">
📤 Upload Bukti Pembayaran
</button>

</form>

</div>

</div>

<?php include 'includes/footer.php'; ?>

<script>
function updateFileName(){
    const fileInput = document.getElementById('bukti');
    const fileName = document.getElementById('fileName');
    const preview = document.getElementById('preview');
    
    if(fileInput.files.length > 0){
        const file = fileInput.files[0];
        fileName.innerHTML = '✅ File: ' + file.name + ' (' + (file.size/1024).toFixed(2) + ' KB)';
        
        // Preview image
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}
</script>

<?php

if(isset($_POST['upload'])){
    // Validasi file
    if(empty($_FILES['bukti']['name'])){
        echo "<script>alert('Pilih file terlebih dahulu'); window.location='upload_pembayaran.php?id=$id_order';</script>";
        exit;
    }
    
    $file_name = $_FILES['bukti']['name'];
    $file_tmp = $_FILES['bukti']['tmp_name'];
    $file_size = $_FILES['bukti']['size'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    // Validasi ekstensi
    $allowed_ext = ['jpg', 'jpeg', 'png'];
    if(!in_array($file_ext, $allowed_ext)){
        echo "<script>alert('Format file harus JPG atau PNG'); window.location='upload_pembayaran.php?id=$id_order';</script>";
        exit;
    }
    
    // Validasi ukuran (max 5MB)
    if($file_size > 5000000){
        echo "<script>alert('Ukuran file maksimal 5MB'); window.location='upload_pembayaran.php?id=$id_order';</script>";
        exit;
    }
    
    // Rename file untuk keamanan
    $new_filename = 'bukti_' . $id_order . '_' . time() . '.' . $file_ext;
    $upload_path = 'uploads/' . $new_filename;
    
    if(move_uploaded_file($file_tmp, $upload_path)){
        // Insert ke database
        $result = $conn->query("UPDATE orders SET bukti_pembayaran='$new_filename', status='pembayaran dikirim' WHERE id_order='$id_order'");
        
        if($result){
            echo "<script>alert('Bukti pembayaran berhasil diunggah!\\nTunggu verifikasi admin'); window.location='orders.php';</script>";
        } else {
            echo "<script>alert('Error menyimpan data'); window.location='upload_pembayaran.php?id=$id_order';</script>";
        }
    } else {
        echo "<script>alert('Gagal mengupload file'); window.location='upload_pembayaran.php?id=$id_order';</script>";
    }
}

?>