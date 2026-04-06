<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id_order = $_GET['id'];

$order = $conn->query("SELECT * FROM orders WHERE id_order='$id_order'")->fetch_assoc();

if(!$order){
    echo "Order tidak ditemukan";
    exit;
}
?>

<style>

.payment-card{
    background:white;
    border-radius:16px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

.bank-box{
    background:#f9fafb;
    padding:15px;
    border-radius:10px;
    margin-top:10px;
}

.total{
    color:#ee4d2d;
    font-size:26px;
    font-weight:700;
}

.btn-upload{
    background:#ee4d2d;
    border:none;
    border-radius:10px;
}

.btn-upload:hover{
    background:#d84325;
}

</style>

<div class="container mt-5">

<h4 class="mb-4">💳 Pembayaran</h4>

<div class="payment-card">

<p class="mb-2">Silakan transfer ke rekening berikut:</p>

<div class="bank-box">

<?php if($order['metode_pembayaran'] == 'BCA'){ ?>
<strong>🏦 Bank BCA</strong><br>
No Rekening: <b>123456789</b><br>
Atas Nama: Ecommerce

<?php } elseif($order['metode_pembayaran'] == 'BRI'){ ?>
<strong>🏦 Bank BRI</strong><br>
No Rekening: <b>987654321</b><br>
Atas Nama: Ecommerce

<?php } else { ?>
<strong>🏦 Bank Mandiri</strong><br>
No Rekening: <b>111222333</b><br>
Atas Nama: Ecommerce
<?php } ?>

</div>

<hr>

<div class="d-flex justify-content-between align-items-center">

<div>
<p class="mb-1">Total Pembayaran</p>
<div class="total">
Rp <?php echo number_format($order['total_harga']); ?>
</div>
</div>

</div>

<a href="upload_bukti.php?id=<?php echo $order['id_order']; ?>" 
class="btn btn-upload text-white w-100 mt-4">
📤 Upload Bukti Pembayaran
</a>

</div>

</div>

<?php include 'includes/footer.php'; ?>