<?php
include __DIR__ . '/../config/database.php';

// pastikan kolom created_at dan alamat ada
$checkCreatedAt = $conn->query("SHOW COLUMNS FROM users LIKE 'created_at'");
if($checkCreatedAt->num_rows == 0){
    $conn->query("ALTER TABLE users ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP");
}

$checkAlamat = $conn->query("SHOW COLUMNS FROM users LIKE 'alamat'");
if($checkAlamat->num_rows == 0){
    $conn->query("ALTER TABLE users ADD COLUMN alamat TEXT");
}

$data = $conn->query("SELECT * FROM users WHERE role='customer' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola Customer</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#fff7f2;
    font-family:'Inter', sans-serif;
}

/* SIDEBAR */
.sidebar{
    height:100vh;
    background: linear-gradient(180deg,#ff6a3d,#ff3d2e);
    color:white;
    padding:30px 20px;
    position:fixed;
    width:250px;
}

.sidebar h4{
    font-weight:700;
    margin-bottom:40px;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    color:#ffe5dc;
    text-decoration:none;
    margin-bottom:10px;
    padding:12px;
    border-radius:12px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
    color:white;
}

/* CONTENT */
.content{
    margin-left:270px;
    padding:40px;
}

/* CARD */
.card{
    border:none;
    border-radius:20px;
    background:white;
    box-shadow:0 10px 30px rgba(255,100,50,0.08);
}

/* HEADER */
.header-title{
    font-weight:700;
    color:#ff4d2d;
}

/* TABLE */
.table{
    border-radius:12px;
    overflow:hidden;
}

.table thead{
    background:linear-gradient(135deg,#ff7a4d,#ff3d2e);
    color:white;
}

.table tbody tr{
    transition:0.2s;
}

.table tbody tr:hover{
    background:#fff1eb;
    transform:scale(1.01);
}

/* TEXT */
.email{
    color:#6b7280;
    font-size:13px;
}

/* BUTTON */
.btn-danger{
    background:#ef4444;
    border:none;
    border-radius:10px;
}

.btn-danger:hover{
    opacity:0.9;
}

.btn i{
    margin-right:5px;
}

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

<div class="card p-4">

<div class="d-flex justify-content-between align-items-center mb-4">
<h4 class="header-title"><i class="fa-solid fa-users"></i> Kelola Customer</h4>
<span style="color:#fb923c">Data Customer</span>
</div>

<table class="table table-hover align-middle">

<thead>
<tr>
<th>ID</th>
<th>Customer</th>
<th>Email</th>
<th>No. WA</th>
<th>Alamat</th>
<th>Tgl Daftar</th>
<td class="text-center">
</td>
</tr>
</thead>

<tbody>

<?php while($row = $data->fetch_assoc()){ ?>

<tr>

<td><?= $row['id'] ?></td>

<td>
<strong><?= $row['nama'] ?></strong>
</td>

<td class="email">
<i class="fa-solid fa-envelope"></i> <?= $row['email'] ?>
</td>

<td>
<i class="fa-solid fa-phone"></i> <?= !empty($row['no_wa']) ? $row['no_wa'] : '-' ?>
</td>

<td>
<small><?= !empty($row['alamat']) ? substr($row['alamat'], 0, 50) . '...' : '-' ?></small>
</td>

<td>
<small class="text-muted"><?= !empty($row['created_at']) ? date('d M Y', strtotime($row['created_at'])) : '-' ?></small>
</td>

<td class="text-center">

<a href="customer_detail.php?id=<?= $row['id'] ?>" 
class="btn btn-dark btn-sm">
<i class="fa-solid fa-eye"></i> Detail
</a>

<a href="hapus_customer.php?id=<?= $row['id'] ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus customer?')">
<i class="fa-solid fa-trash"></i> Hapus
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>
