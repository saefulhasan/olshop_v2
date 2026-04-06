<?php 
session_start();
require_once 'config/database.php'; 
require_once 'includes/header.php'; 

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user']['id'];
$page = isset($_GET['page']) ? $_GET['page'] : 'profile';

// pastikan kolom no_wa ada
$checkColumn = $conn->query("SHOW COLUMNS FROM users LIKE 'no_wa'");
if($checkColumn->num_rows == 0){
    $conn->query("ALTER TABLE users ADD COLUMN no_wa VARCHAR(20) NULL");
}

// ambil data user
$user = $conn->query("SELECT * FROM users WHERE id='$id'")->fetch_assoc();
?>

<style>

/* SIDEBAR */
.sidebar{
    background:white;
    padding:20px;
    border-radius:12px;
}

.sidebar a{
    display:block;
    padding:10px;
    text-decoration:none;
    color:#333;
}

.sidebar a.active{
    color:#ee4d2d;
    font-weight:bold;
}

/* CONTENT */
.content-box{
    background:white;
    padding:20px;
    border-radius:12px;
}

/* TAB */
.order-tab a{
    margin-right:20px;
    text-decoration:none;
    color:#555;
    padding-bottom:5px;
}

.order-tab a.active{
    color:#ee4d2d;
    border-bottom:2px solid #ee4d2d;
}

/* ORDER BOX */
.order-box{
    background:#fff;
    border-radius:10px;
    padding:15px;
    margin-bottom:15px;
    border:1px solid #eee;
}

.status{
    color:#ee4d2d;
    font-weight:bold;
}

.product-img{
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:8px;
}

.total{
    color:#ee4d2d;
    font-size:18px;
    font-weight:bold;
}

.btn-orange{
    background:#ee4d2d;
    color:white;
    border:none;
}

</style>

<div class="container mt-4">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-3">
    <div class="sidebar">

        <h6><?= $user['nama']; ?></h6>

        <a href="profile.php?page=profile" class="<?= $page=='profile'?'active':'' ?>">
            👤 Akun Saya
        </a>

        <a href="profile.php?page=orders" class="<?= $page=='orders'?'active':'' ?>">
            📦 Pesanan Saya
        </a>

    </div>
</div>

<!-- CONTENT -->
<div class="col-md-9">
<div class="content-box">

<?php if($page == 'profile'){ ?>

<!-- ================= PROFILE ================= -->
<h5 class="mb-3">Profil Saya</h5>

<form method="POST">

<label>Nama</label>
<input type="text" name="nama" class="form-control mb-3"
value="<?= $user['nama']; ?>">

<label>Email</label>
<input type="email" name="email" class="form-control mb-3"
value="<?= $user['email']; ?>">

<label>No. WhatsApp</label>
<input type="text" name="no_wa" class="form-control mb-3" value="<?= isset($user['no_wa']) ? $user['no_wa'] : ''; ?>">

<label>Alamat</label>
<textarea name="alamat" class="form-control mb-3"><?= $user['alamat']; ?></textarea>

<button name="update_profile" class="btn btn-orange">
Simpan Perubahan
</button>

</form>

<?php } ?>


<?php if($page == 'orders'){ ?>

<h5 class="mb-3">Pesanan Saya</h5>

<!-- TAB -->
<div class="order-tab mb-3">
    <a href="profile.php?page=orders">All</a>
    <a href="profile.php?page=orders&status=menunggu pembayaran">Belum Bayar</a>
    <a href="profile.php?page=orders&status=diproses">Sedang Dikemas</a>
    <a href="profile.php?page=orders&status=dikirim">Dikirim</a>
    <a href="profile.php?page=orders&status=selesai">Selesai</a>
</div>

<?php
$status = isset($_GET['status']) ? $_GET['status'] : '';

$query = "SELECT * FROM orders WHERE id_user='$id'";
if($status != ''){
    $query .= " AND status='$status'";
}
$query .= " ORDER BY id_order DESC";

$data = $conn->query($query);

if($data->num_rows == 0){
    echo "<div class='text-muted'>Tidak ada pesanan</div>";
}
?>

<?php while($o = $data->fetch_assoc()){ ?>

<div class="order-box">

<!-- HEADER -->
<div class="d-flex justify-content-between mb-2">
<div>
<div class="text-muted small">No. Pesanan #<?= $o['id_order']; ?></div>
<div class="text-muted small">Tanggal: <?= date('d M Y', strtotime($o['tanggal_order'])); ?> | Jam: <?= date('H:i', strtotime($o['tanggal_order'])); ?></div>
</div>
<div class="status"><?= strtoupper($o['status']); ?></div>
</div>

<!-- PRODUK -->
<?php
$items = $conn->query("
SELECT products.nama_produk, products.gambar_produk, order_detail.qty, order_detail.harga
FROM order_detail
JOIN products ON products.id_produk = order_detail.id_produk
WHERE order_detail.id_order='".$o['id_order']."'
");

if($items->num_rows == 0){
    echo "<div class='text-muted'>Produk tidak ditemukan</div>";
}
?>

<?php while($item = $items->fetch_assoc()){ ?>

<div class="d-flex align-items-center mb-3">

<!-- GAMBAR -->
<img src="uploads/<?= $item['gambar_produk']; ?>" class="product-img">

<!-- NAMA -->
<div class="ms-3 flex-grow-1">
<strong><?= $item['nama_produk']; ?></strong><br>
<small class="text-muted">Jumlah: <?= $item['qty']; ?></small>
</div>

<!-- HARGA -->
<div class="text-end">
Rp <?= number_format($item['harga']); ?>
</div>

</div>

<?php } ?>

<hr>

<!-- TOTAL -->
<div class="d-flex justify-content-end align-items-center">
<div class="me-3">Total Pesanan:</div>
<div class="total">Rp <?= number_format($o['total_harga']); ?></div>
</div>

<!-- ACTION -->
<div class="text-end mt-3">

<?php if($o['status']=='dikirim'){ ?>
<a href="profile.php?page=orders&selesai=<?= $o['id_order']; ?>" 
class="btn btn-orange btn-sm">
Pesanan Selesai
</a>
<?php } ?>

<a href="#" class="btn btn-outline-secondary btn-sm">
Hubungi Penjual
</a>

</div>

</div>

<?php } ?>

<?php } ?>

</div>
</div>

</div>
</div>

<?php include 'includes/footer.php'; ?>

<?php
// UPDATE PROFILE
if(isset($_POST['update_profile'])){
$nama   = $_POST['nama'];
$email  = $_POST['email'];
$no_wa  = $_POST['no_wa'];
$alamat = $_POST['alamat'];

$conn->query("
UPDATE users SET 
nama='$nama', email='$email', no_wa='$no_wa', alamat='$alamat'
WHERE id='$id'
");

$_SESSION['user']['nama'] = $nama;
$_SESSION['user']['no_wa'] = $no_wa;

echo "<script>alert('Berhasil update'); location='profile.php';</script>";
}

// SELESAIKAN PESANAN
if(isset($_GET['selesai'])){
$id_order = $_GET['selesai'];

$conn->query("
UPDATE orders SET status='selesai' 
WHERE id_order='$id_order'
");

echo "<script>location='profile.php?page=orders';</script>";
}
?>