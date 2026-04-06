<?php
include __DIR__ . '/../config/database.php';
$data = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola Produk</title>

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

/* BUTTON */
.btn-primary{
    background:linear-gradient(135deg,#ff7a4d,#ff3d2e);
    border:none;
    border-radius:10px;
    padding:8px 16px;
    font-weight:600;
}

.btn-primary:hover{
    opacity:0.9;
}

.btn-warning{
    background:#fb923c;
    border:none;
}

.btn-danger{
    background:#ef4444;
    border:none;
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

/* PRICE */
.harga{
    color:#ea580c;
    font-weight:600;
}

/* ICON BUTTON */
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
<h4 class="header-title"><i class="fa-solid fa-box"></i> Kelola Produk</h4>

<a href="product_add.php" class="btn btn-primary">
<i class="fa-solid fa-plus"></i> Tambah Produk
</a>
</div>

<table class="table table-hover align-middle">

<thead>
<tr>
<th>ID</th>
<th>Produk</th>
<th>Harga</th>
<th class="text-center">Aksi</th>
</tr>
</thead>

<tbody>

<?php while($p = $data->fetch_assoc()){ ?>

<tr>

<td><?php echo $p['id_produk']; ?></td>

<td>
<strong><?php echo $p['nama_produk']; ?></strong>
</td>

<td class="harga">
Rp <?php echo number_format($p['harga']); ?>
</td>

<td class="text-center">

<a href="product_edit.php?id=<?php echo $p['id_produk']; ?>" 
class="btn btn-warning btn-sm">
<i class="fa-solid fa-pen"></i> Edit
</a>

<a href="product_delete.php?id=<?php echo $p['id_produk']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus produk?')">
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