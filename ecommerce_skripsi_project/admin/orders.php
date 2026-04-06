<?php
include __DIR__ . '/../config/database.php';

$data = $conn->query("
SELECT 
    orders.*, 
    users.nama,
    GROUP_CONCAT(products.nama_produk SEPARATOR ', ') AS produk,
    SUM(order_detail.qty) AS total_item
FROM orders
JOIN users ON orders.id_user = users.id
LEFT JOIN order_detail ON orders.id_order = order_detail.id_order
LEFT JOIN products ON order_detail.id_produk = products.id_produk
GROUP BY orders.id_order
ORDER BY orders.id_order DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#fff7f2;
    font-family:'Inter', sans-serif;
}

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    background:linear-gradient(180deg,#ff6a3d,#ff3d2e);
    color:white;
    padding:30px 20px;
}

.sidebar h4{
    margin-bottom:30px;
    font-weight:700;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    color:#ffe5dc;
    margin-bottom:10px;
    text-decoration:none;
    padding:12px;
    border-radius:12px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
    color:white;
}

.content{
    margin-left:270px;
    padding:40px;
}

.header-title{
    color:#ff4d2d;
    font-weight:700;
}

.order-card{
    background:white;
    border-radius:20px;
    padding:20px;
    margin-bottom:20px;
    box-shadow:0 10px 30px rgba(255,100,50,0.08);
    transition:0.3s;
}

.order-card:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 40px rgba(255,100,50,0.15);
}

.status{
    font-size:12px;
    padding:6px 12px;
    border-radius:20px;
    font-weight:600;
}

.s-warning{ background:#fff3cd; color:#b45309; }
.s-primary{ background:#cfe2ff; color:#1d4ed8; }
.s-info{ background:#cff4fc; color:#0891b2; }
.s-success{ background:#d1e7dd; color:#047857; }

.total{
    color:#ea580c;
    font-weight:700;
    font-size:18px;
}

.btn{
    border-radius:10px;
    font-size:12px;
    padding:6px 10px;
}

.btn-primary{ background:#3b82f6; border:none; }
.btn-info{ background:#06b6d4; border:none; }
.btn-success{ background:#10b981; border:none; }
.btn-dark{ background:#374151; border:none; }

.btn i{ margin-right:4px; }

</style>

</head>

<body>

<div class="sidebar">
<h4><i class="fa-solid fa-store"></i> Admin Panel</h4>

<a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
<a href="products.php"><i class="fa-solid fa-box"></i> Produk</a>
<a href="customers.php"><i class="fa-solid fa-users"></i> Customer</a>
<a href="payments.php"><i class="fa-solid fa-credit-card"></i> Pembayaran</a>
<a href="orders.php"><i class="fa-solid fa-file-invoice"></i> Orders</a>
<a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="content">

<h4 class="header-title mb-4">
<i class="fa-solid fa-box"></i> Manajemen Orders
</h4>

<?php if($data->num_rows > 0){ ?>

<?php while($o=$data->fetch_assoc()){ ?>

<div class="order-card">

<div class="d-flex justify-content-between mb-3">

<div>
<strong>#<?= $o['id_order'] ?></strong><br>

<small class="text-muted">
<i class="fa-solid fa-user"></i> <?= $o['nama'] ?>
</small>

<br>
<small class="text-muted">
<i class="fa-solid fa-box"></i> 
<?= $o['produk'] ? $o['produk'] : 'Tidak ada produk' ?>
</small>

<br>
<small class="text-muted">
<i class="fa-solid fa-layer-group"></i> 
Total Item: <?= $o['total_item'] ? $o['total_item'] : 0 ?>
</small>

</div>

<div>
<?php
$status = strtolower($o['status']);

if($status == 'menunggu pembayaran'){
    echo "<span class='status s-warning'>Menunggu</span>";
}elseif($status == 'diproses'){
    echo "<span class='status s-primary'>Diproses</span>";
}elseif($status == 'dikirim'){
    echo "<span class='status s-info'>Dikirim</span>";
}elseif($status == 'selesai'){
    echo "<span class='status s-success'>Selesai</span>";
}else{
    echo "<span class='status'>$status</span>";
}
?>
</div>

</div>

<div class="d-flex justify-content-between align-items-center">

<div>
<p class="mb-1 text-muted">Total</p>
<div class="total">Rp <?= number_format($o['total_harga']) ?></div>
</div>

<div class="d-flex gap-2">

<a href="order_detail.php?id=<?= $o['id_order'] ?>" class="btn btn-dark btn-sm">
<i class="fa-solid fa-eye"></i> Detail
</a>

<a href="order_proses.php?id=<?= $o['id_order'] ?>" class="btn btn-primary btn-sm">
<i class="fa-solid fa-gear"></i> Proses
</a>

<a href="order_kirim.php?id=<?= $o['id_order'] ?>" class="btn btn-info btn-sm">
<i class="fa-solid fa-truck"></i> Kirim
</a>

<a href="order_selesai.php?id=<?= $o['id_order'] ?>" class="btn btn-success btn-sm">
<i class="fa-solid fa-check"></i> Selesai
</a>

</div>

</div>

</div>

<?php } ?>

<?php } else { ?>

<div class="text-center text-muted">Belum ada order</div>

<?php } ?>

</div>

</body>
</html>