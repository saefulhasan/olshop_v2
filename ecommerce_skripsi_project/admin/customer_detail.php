
<?php
include __DIR__ . '/../config/database.php';

// VALIDASI ID
if(!isset($_GET['id'])){
    echo "ID tidak ditemukan";
    exit;
}

$id = $_GET['id'];

// AMBIL DATA CUSTOMER
$user = $conn->query("SELECT * FROM users WHERE id='$id'")->fetch_assoc();

if(!$user){
    echo "Customer tidak ditemukan";
    exit;
}

// AMBIL RIWAYAT ORDER
$orders = $conn->query("
SELECT 
    orders.*, 
    COUNT(order_detail.id_produk) as total_item
FROM orders
LEFT JOIN order_detail ON orders.id_order = order_detail.id_order
WHERE orders.id_user='$id'
GROUP BY orders.id_order
ORDER BY orders.id_order DESC
");

// HITUNG TOTAL BELANJA
$totalBelanja = $conn->query("
SELECT SUM(total_harga) as total 
FROM orders 
WHERE id_user='$id'
")->fetch_assoc();

$totalBelanja = $totalBelanja['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Customer</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background:#fff7f2;
}

.card{
    border:none;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.label{
    font-weight:600;
    color:#6b7280;
}

.value{
    font-size:16px;
}

.header-title{
    color:#ff4d2d;
    font-weight:700;
}
</style>

</head>

<body class="p-4">

<div class="container">

<!-- CARD DATA CUSTOMER -->
<div class="card p-4 mb-4">

<h4 class="header-title mb-4">
<i class="fa-solid fa-user"></i> Detail Customer
</h4>

<div class="row mb-2">
<div class="col-md-3 label">ID</div>
<div class="col-md-9 value"><?= $user['id'] ?></div>
</div>

<div class="row mb-2">
<div class="col-md-3 label">Nama</div>
<div class="col-md-9 value"><?= $user['nama'] ?></div>
</div>

<div class="row mb-2">
<div class="col-md-3 label">Email</div>
<div class="col-md-9 value"><?= $user['email'] ?></div>
</div>

<div class="row mb-2">
<div class="col-md-3 label">No WhatsApp</div>
<div class="col-md-9 value"><?= !empty($user['no_wa']) ? $user['no_wa'] : '-' ?></div>
</div>

<div class="row mb-2">
<div class="col-md-3 label">Alamat</div>
<div class="col-md-9 value"><?= !empty($user['alamat']) ? $user['alamat'] : '-' ?></div>
</div>

<div class="row mb-2">
<div class="col-md-3 label">Total Belanja</div>
<div class="col-md-9 value text-success">
Rp <?= number_format($totalBelanja) ?>
</div>
</div>

</div>

<!-- RIWAYAT ORDER -->
<div class="card p-4">

<h5 class="mb-3">
<i class="fa-solid fa-cart-shopping"></i> Riwayat Order
</h5>

<table class="table table-bordered table-hover">

<thead>
<tr>
<th>ID Order</th>
<th>Total</th>
<th>Item</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php if($orders->num_rows > 0): ?>
<?php while($o = $orders->fetch_assoc()): ?>

<tr>
<td>#<?= $o['id_order'] ?></td>
<td>Rp <?= number_format($o['total_harga']) ?></td>
<td><?= $o['total_item'] ?></td>
<td><?= $o['status'] ?></td>

<td>
<a href="order_detail.php?id=<?= $o['id_order'] ?>" class="btn btn-dark btn-sm">
<i class="fa-solid fa-eye"></i> Detail
</a>
</td>

</tr>

<?php endwhile; ?>
<?php else: ?>

<tr>
<td colspan="5" class="text-center text-muted">
Belum ada order
</td>
</tr>

<?php endif; ?>

</tbody>

</table>

</div>

<br>

<a href="customers.php" class="btn btn-secondary">
<i class="fa-solid fa-arrow-left"></i> Kembali
</a>

</div>

</body>
</html>
