<?php 
include 'config/database.php';
include 'includes/header.php'; 

// VALIDASI ID
if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

$p = $conn->query("SELECT * FROM products WHERE id_produk='$id'")->fetch_assoc();

if(!$p){
    echo "Produk tidak ditemukan";
    exit;
}
?>

<style>

/* CARD */
.detail-card{
    background:white;
    border-radius:16px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
}

/* IMAGE */
.product-img{
    width:100%;
    border-radius:12px;
}

/* HARGA */
.harga{
    color:#ee4d2d;
    font-weight:700;
    font-size:24px;
}

/* RATING */
.rating{
    color:#f59e0b;
    font-size:14px;
}

/* BUTTON */
.btn-cart{
    background:#ee4d2d;
    color:white;
    border:none;
    border-radius:8px;
}

.btn-cart:hover{
    background:#d84325;
}

/* INPUT */
.qty{
    width:80px;
}

/* BOX INFO */
.info-box{
    background:#f9fafb;
    padding:10px;
    border-radius:8px;
    font-size:13px;
    margin-top:10px;
}

</style>

<div class="container mt-5">

<div class="detail-card">

<div class="row">

<!-- GAMBAR -->
<div class="col-md-5 mb-3">
<img src="uploads/<?php echo $p['gambar_produk']; ?>" class="product-img">
</div>

<!-- DETAIL -->
<div class="col-md-7">

<h4><?php echo $p['nama_produk']; ?></h4>

<!-- RATING -->
<div class="rating mb-2">
⭐ 4.9 | Terjual 100+
</div>

<!-- HARGA -->
<div class="harga mb-3">
Rp <?php echo number_format($p['harga']); ?>
</div>

<!-- DESKRIPSI -->
<p><?php echo $p['deskripsi']; ?></p>

<!-- INFO -->
<div class="info-box">
🚚 Gratis Ongkir | 📦 Stok tersedia
</div>

<hr>

<?php if(isset($_SESSION['user'])){ ?>

<form method="POST" action="cart_add.php" id="productForm" class="d-flex align-items-center gap-2 mb-2">

<input type="hidden" name="id_produk" value="<?php echo $p['id_produk']; ?>">

<div class="d-flex align-items-center gap-2">
<input type="number" name="jumlah" value="1" min="1" max="<?php echo $p['stok']; ?>" class="form-control qty" id="product_qty">
<span class="text-muted small">pcs</span>
</div>

<button type="submit" name="action" value="cart" class="btn btn-cart">
🛒 Tambah ke Keranjang
</button>

<button type="button" onclick="buyNow()" class="btn btn-success">
Beli Sekarang
</button>

</form>

<script>
function buyNow() {
    const qty = document.getElementById('product_qty').value;
    const productId = '<?php echo $p['id_produk']; ?>';
    window.location.href = 'checkout.php?id=' + productId + '&qty=' + qty;
}
</script>

<?php } else { ?>

<div class="alert alert-warning mt-3">
Silakan login untuk membeli produk
</div>

<a href="login.php" class="btn btn-danger">
Login Sekarang
</a>

<?php } ?>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>