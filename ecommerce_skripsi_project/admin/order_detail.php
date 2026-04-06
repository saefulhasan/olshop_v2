<?php
include __DIR__ . '/../config/database.php';

$id = $_GET['id'];

// ambil data order + user
$order = $conn->query("
    SELECT orders.*, users.nama, users.no_wa 
    FROM orders 
    JOIN users ON orders.id_user = users.id 
    WHERE id_order = $id
")->fetch_assoc();

// ambil detail produk dalam order
$detail = $conn->query("
    SELECT order_detail.*, products.nama_produk, products.gambar_produk
    FROM order_detail
    JOIN products ON order_detail.id_produk = products.id_produk
    WHERE id_order = $id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Order</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
@media print {
  body {
    margin: 0;
    width: 210mm;
    height: 210mm;
  }
  .p-4 { padding: 12px !important; }
  .btn { display: none !important; }
  .table { font-size: 12px; }
}
</style>
</head>

<body class="p-4">

<h3>Detail Order #<?= $order['id_order'] ?></h3>
<p>Customer: <strong><?= $order['nama'] ?></strong></p>
<p>No. WA: <strong><?= !empty($order['no_wa']) ? $order['no_wa'] : 'Tidak tersedia' ?></strong></p>
<p>Alamat Kirim: <strong><?= !empty($order['alamat_pengiriman']) ? $order['alamat_pengiriman'] : 'Tidak tersedia' ?></strong></p>
<p class="text-muted">Tanggal: <?= date('d M Y', strtotime($order['tanggal_order'])); ?> | Jam: <?= date('H:i', strtotime($order['tanggal_order'])); ?></p>

<button class="btn btn-success mb-3" onclick="window.print()">Cetak</button>

<table class="table table-bordered">
<thead>
<tr>
<th>Gambar</th>
<th>Produk</th>
<th>Harga</th>
<th>Qty</th>
<th>Subtotal</th>
</tr>
</thead>

<tbody>
<?php while($d = $detail->fetch_assoc()){ ?>
<tr>
<td><img src="../uploads/<?= $d['gambar_produk'] ?>" width="60" alt="<?= $d['nama_produk'] ?>"></td>
<td><?= $d['nama_produk'] ?></td>
<td>Rp <?= number_format($d['harga']) ?></td>
<td><?= $d['qty'] ?></td>
<td>Rp <?= number_format($d['harga'] * $d['qty']) ?></td>
</tr>
<?php } ?>
</tbody>

</table>

<h5>Total: Rp <?= number_format($order['total_harga']) ?></h5>

<a href="orders.php" class="btn btn-secondary">Kembali</a>

</body>
</html>