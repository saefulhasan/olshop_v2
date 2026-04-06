<?php
include __DIR__ . '/../config/database.php';

$produk = 0;
$user   = 0;
$order  = 0;
$pending = 0;

$q1 = $conn->query("SELECT COUNT(*) as t FROM products");
if($q1){ $produk = $q1->fetch_assoc()['t']; }

$q2 = $conn->query("SELECT COUNT(*) as t FROM users WHERE role='customer'");
if($q2){ $user = $q2->fetch_assoc()['t']; }

$q3 = $conn->query("SELECT COUNT(*) as t FROM orders");
if($q3){ $order = $q3->fetch_assoc()['t']; }

$q4 = $conn->query("SELECT COUNT(*) as t FROM orders WHERE status='Menunggu Pembayaran'");
if($q4){ $pending = $q4->fetch_assoc()['t']; }
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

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
    margin-bottom:40px;
    font-weight:700;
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

/* TOPBAR */
.topbar{
    background:white;
    padding:18px 25px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(255,100,50,0.1);
    margin-bottom:30px;
}

.topbar h5{
    font-weight:600;
    color:#ff4d2d;
}

/* CARD */
.card{
    border:none;
    border-radius:20px;
    background:white;
    box-shadow:0 10px 30px rgba(255,100,50,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 40px rgba(255,100,50,0.15);
}

.title{
    font-size:13px;
    color:#f97316;
}

.stat{
    font-size:36px;
    font-weight:700;
    margin-top:5px;
    color:#1f2937;
}

/* ICON BOX */
.icon-box{
    width:60px;
    height:60px;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
    color:white;
}

.bg1{ background:linear-gradient(135deg,#ff7a4d,#ff3d2e); }
.bg2{ background:linear-gradient(135deg,#fb923c,#f97316); }
.bg3{ background:linear-gradient(135deg,#f59e0b,#ea580c); }
.bg4{ background:linear-gradient(135deg,#ff9a3c,#ff6a00); }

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

<div class="topbar d-flex justify-content-between align-items-center">
    <h5>Dashboard Overview</h5>
    <span style="color:#fb923c">Admin Panel</span>
</div>

<div class="row">

<div class="col-md-3 mb-4">
<div class="card p-4 d-flex justify-content-between align-items-center flex-row">
<div>
<div class="title">Total Produk</div>
<div class="stat"><?= $produk ?></div>
</div>
<div class="icon-box bg1"><i class="fa-solid fa-box"></i></div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card p-4 d-flex justify-content-between align-items-center flex-row">
<div>
<div class="title">Total Customer</div>
<div class="stat"><?= $user ?></div>
</div>
<div class="icon-box bg2"><i class="fa-solid fa-users"></i></div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card p-4 d-flex justify-content-between align-items-center flex-row">
<div>
<div class="title">Total Order</div>
<div class="stat"><?= $order ?></div>
</div>
<div class="icon-box bg3"><i class="fa-solid fa-cart-shopping"></i></div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card p-4 d-flex justify-content-between align-items-center flex-row">
<div>
<div class="title">Menunggu Pembayaran</div>
<div class="stat"><?= $pending ?></div>
</div>
<div class="icon-box bg4"><i class="fa-solid fa-clock"></i></div>
</div>
</div>

</div>

</div>

</body>
</html>
