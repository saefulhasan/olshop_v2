<?php 
include 'config/database.php';
include 'includes/header.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user']['id'];
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

$query = "SELECT * FROM orders WHERE id_user='$id'";

if($status_filter != ''){
    $query .= " AND status='$status_filter'";
}

$query .= " ORDER BY id_order DESC";

$data = $conn->query($query);
?>

<style>

.order-card{
    background:white;
    border-radius:16px;
    padding:20px;
    margin-bottom:15px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
}

.status{
    font-size:12px;
    padding:5px 10px;
    border-radius:8px;
    font-weight:500;
}

.s-warning{ background:#fff3cd; color:#856404; }
.s-primary{ background:#cfe2ff; color:#084298; }
.s-info{ background:#cff4fc; color:#055160; }
.s-success{ background:#d1e7dd; color:#0f5132; }

.total{
    color:#ee4d2d;
    font-weight:700;
    font-size:16px;
}

.tab a{
    margin-right:15px;
    text-decoration:none;
    color:#333;
}

.tab a.active{
    color:#ee4d2d;
    font-weight:bold;
}

</style>

<div class="container mt-5">

<h4 class="mb-4">📦 Pesanan Saya</h4>

<!-- TAB FILTER -->
<div class="tab mb-4">
    <a href="orders.php" class="<?= $status_filter==''?'active':'' ?>">Semua</a>
    <a href="orders.php?status=menunggu pembayaran">Belum Bayar</a>
    <a href="orders.php?status=dikirim">Dikirim</a>
    <a href="orders.php?status=selesai">Selesai</a>
</div>

<?php if($data->num_rows > 0){ ?>

<?php while($o = $data->fetch_assoc()){ ?>

<div class="order-card">

<!-- HEADER -->
<div class="d-flex justify-content-between mb-3">
<div>
<strong>Order #<?= $o['id_order'] ?></strong><br>
<small class="text-muted">Tanggal: <?= date('d M Y', strtotime($o['tanggal_order'])); ?> | Jam: <?= date('H:i', strtotime($o['tanggal_order'])); ?></small>
</div>

<?php
$status = strtolower($o['status']);

if($status == 'menunggu pembayaran'){
    echo "<span class='status s-warning'>Menunggu Pembayaran</span>";
}
elseif($status == 'diproses'){
    echo "<span class='status s-primary'>Diproses</span>";
}
elseif($status == 'dikirim'){
    echo "<span class='status s-info'>Dikirim</span>";
}
elseif($status == 'selesai'){
    echo "<span class='status s-success'>Selesai</span>";
}
else{
    echo "<span class='status'>$status</span>";
}
?>
</div>

<!-- LIST PRODUK -->
<?php
$items = $conn->query("
SELECT p.nama_produk, p.gambar_produk, od.qty, od.harga
FROM order_detail od
JOIN products p ON p.id_produk = od.id_produk
WHERE od.id_order='".$o['id_order']."'
");

$total_item = 0;
?>

<?php while($item = $items->fetch_assoc()){ 
$total_item += $item['qty'];
?>

<div class="d-flex align-items-center mb-3">

<img src="uploads/<?= $item['gambar_produk']; ?>" width="60" class="rounded">

<div class="ms-3 flex-grow-1">
<strong><?= $item['nama_produk']; ?></strong><br>
<small class="text-muted">
<?= $item['qty']; ?> x Rp <?= number_format($item['harga']); ?>
</small>
</div>

<div class="text-end">
Rp <?= number_format($item['qty'] * $item['harga']); ?>
</div>

</div>

<?php } ?>

<hr>

<!-- TOTAL ITEM -->
<div class="text-muted mb-2">
Total Produk: <?= $total_item ?>
</div>

<!-- TOTAL HARGA -->
<div class="d-flex justify-content-between align-items-center">
<div>Total Belanja</div>
<div class="total">
Rp <?= number_format($o['total_harga']); ?>
</div>
</div>

<!-- ACTION -->
<div class="text-end mt-3">

<?php if($status == 'menunggu pembayaran'){ ?>
    <a href="pembayaran.php?id=<?= $o['id_order']; ?>" class="btn btn-warning btn-sm">
        Bayar Sekarang
    </a>
<?php } ?>

<?php if($status == 'dikirim'){ ?>
    <a href="orders.php?selesai=<?= $o['id_order']; ?>" class="btn btn-success btn-sm">
        Pesanan Selesai
    </a>
<?php } ?>

</div>

</div>

<?php } ?>

<?php } else { ?>

<div class="text-center text-muted">
Belum ada pesanan
</div>

<?php } ?>

</div>

<?php include 'includes/footer.php'; ?>

<?php
// UPDATE STATUS SELESAI
if(isset($_GET['selesai'])){
    $id_order = $_GET['selesai'];
    $conn->query("UPDATE orders SET status='selesai' WHERE id_order='$id_order'");
    echo "<script>location='orders.php';</script>";
}
?>