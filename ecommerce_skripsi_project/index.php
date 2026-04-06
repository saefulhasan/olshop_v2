<?php 
include 'config/database.php'; 
include 'includes/header.php'; 
?>

<style>

/* GRID */
.product-card{
    background:white;
    border-radius:10px;
    padding:10px;
    transition:0.2s;
    cursor:pointer;
}

.product-card:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* IMAGE */
.product-img{
    width:100%;
    height:160px;
    object-fit:cover;
    border-radius:8px;
}

/* DISKON */
.badge-diskon{
    position:absolute;
    top:8px;
    left:8px;
    background:#ff424f;
    color:white;
    font-size:12px;
    padding:3px 6px;
    border-radius:4px;
}

/* HARGA */
.harga{
    color:#ee4d2d;
    font-weight:700;
    font-size:15px;
}

/* RATING */
.rating{
    font-size:12px;
    color:#f59e0b;
}

/* SOLD */
.sold{
    font-size:12px;
    color:#6b7280;
}

/* BUTTON */
.btn-lihat{
    border-radius:8px;
}

</style>

<h5 class="text-center mb-4 fw-bold">🔥 REKOMENDASI UNTUKMU</h5>

<div class="row">

<?php
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$query = "SELECT * FROM products WHERE nama_produk LIKE '%$search%'";
$data = $conn->query($query);

if($data && $data->num_rows > 0){

while($row = $data->fetch_assoc()){
?>

<div class="col-md-2 col-6 mb-4">

<div class="product-card position-relative">

<!-- DISKON -->
<span class="badge-diskon">-50%</span>

<!-- GAMBAR -->
<img src="uploads/<?php echo $row['gambar_produk']; ?>" class="product-img">

<!-- NAMA -->
<p class="mt-2 mb-1 small">
<?php echo substr($row['nama_produk'],0,40); ?>
</p>

<!-- HARGA -->
<div class="harga">
Rp <?php echo number_format($row['harga']); ?>
</div>

<!-- RATING + SOLD -->
<div class="d-flex justify-content-between mt-1">
<div class="rating">⭐ 4.9</div>
<div class="sold">Terjual 100+</div>
</div>

<!-- BUTTON -->
<a href="detail.php?id=<?php echo $row['id_produk']; ?>" 
class="btn btn-sm btn-outline-danger w-100 mt-2 btn-lihat">
Lihat Detail
</a>

</div>

</div>

<?php } ?>

<?php } else { ?>

<div class="text-center text-muted">
Produk tidak ditemukan
</div>

<?php } ?>

</div>

<?php include 'includes/footer.php'; ?>