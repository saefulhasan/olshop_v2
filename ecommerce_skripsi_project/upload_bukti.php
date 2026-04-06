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
?>

<style>

.upload-card{
    background:white;
    border-radius:16px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

.btn-upload{
    background:#ee4d2d;
    border:none;
    border-radius:10px;
}

.btn-upload:hover{
    background:#d84325;
}

.preview-img{
    max-width:100%;
    margin-top:10px;
    border-radius:10px;
}

</style>

<div class="container mt-5">

<h4 class="mb-4">📤 Upload Bukti Pembayaran</h4>

<div class="upload-card">

<p>Silakan upload bukti transfer untuk pesanan:</p>

<p><strong>Order ID:</strong> #<?php echo $order['id_order']; ?></p>
<p><strong>Total:</strong> Rp <?php echo number_format($order['total_harga']); ?></p>

<hr>

<form method="POST" enctype="multipart/form-data">

<label>Pilih Gambar Bukti Transfer</label>
<input type="file" name="bukti" class="form-control mb-3" accept="image/*" required>

<button name="upload" class="btn btn-upload text-white w-100">
Upload Bukti
</button>

</form>

</div>

</div>

<?php include 'includes/footer.php'; ?>

<?php
if(isset($_POST['upload'])){

$file = $_FILES['bukti']['name'];
$tmp  = $_FILES['bukti']['tmp_name'];

// rename biar unik
$nama_file = time() . "_" . $file;

// upload ke folder uploads
move_uploaded_file($tmp, "uploads/" . $nama_file);

// update database
$conn->query("
UPDATE orders 
SET bukti_pembayaran='$nama_file', status='Menunggu Verifikasi'
WHERE id_order='$id_order'
");

// redirect
echo "<script>
alert('Bukti berhasil diupload, menunggu verifikasi admin');
window.location='orders.php';
</script>";
}
?>