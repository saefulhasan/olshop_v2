<?php 
include 'config/database.php';
include 'includes/header.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user']['id'];

$data = $conn->query("
SELECT cart.*, products.nama_produk, products.harga, products.gambar_produk
FROM cart
JOIN products ON cart.id_produk = products.id_produk
WHERE cart.id_user='$id_user'
");
?>

<style>
.cart-card{
    background:white;
    border-radius:16px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
}

.product-img{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
}

.harga{
    color:#ee4d2d;
    font-weight:600;
}

.qty-btn{
    width:30px;
    height:30px;
    padding:0;
    text-align:center;
}

.qty-number{
    min-width:30px;
    text-align:center;
    font-weight:bold;
}

.form-check-input{
    width:18px;
    height:18px;
}

.form-check-input:checked{
    background-color:#ee4d2d;
    border-color:#ee4d2d;
}
</style>

<div class="container mt-5">

<div class="cart-card">

<h4 class="mb-4">🛒 Keranjang Belanja</h4>

<form method="POST" action="checkout.php" id="checkoutForm">

<table class="table table-hover align-middle">

<thead class="table-dark">
<tr>
<th width="5%">
<input type="checkbox" id="selectAll" class="form-check-input">
</th>
<th>Produk</th>
<th>Harga</th>
<th>Jumlah</th>
<th>Total</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php if($data->num_rows > 0){ ?>

<?php while($c = $data->fetch_assoc()){ 
$subtotal = $c['harga'] * $c['jumlah'];
?>

<tr data-price="<?php echo $subtotal; ?>">

<td>
<input type="checkbox" name="selected_items[]" value="<?php echo $c['id_cart']; ?>" class="form-check-input item-checkbox">
</td>

<td>
<div class="d-flex align-items-center gap-2">
<img src="uploads/<?php echo $c['gambar_produk']; ?>" class="product-img">
<div>
<strong><?php echo $c['nama_produk']; ?></strong>
</div>
</div>
</td>

<td class="harga">
Rp <?php echo number_format($c['harga']); ?>
</td>

<td>
<div class="d-flex align-items-center">

<a href="cart_update.php?action=minus&id=<?php echo $c['id_cart']; ?>" 
class="btn btn-outline-secondary btn-sm qty-btn">-</a>

<span class="mx-2 qty-number"><?php echo $c['jumlah']; ?></span>

<a href="cart_update.php?action=plus&id=<?php echo $c['id_cart']; ?>" 
class="btn btn-outline-secondary btn-sm qty-btn">+</a>

</div>
</td>

<td class="harga">
Rp <?php echo number_format($subtotal); ?>
</td>

<td>
<a href="cart_delete.php?id=<?php echo $c['id_cart']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus produk?')">
Hapus
</a>
</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="6" class="text-center text-muted">
Keranjang masih kosong
</td>
</tr>

<?php } ?>

</tbody>

</table>

<?php if($data->num_rows > 0){ ?>

<div class="row mt-4">
<div class="col-md-8"></div>
<div class="col-md-4">
<div class="card border-0 shadow-sm">
<div class="card-body">

<h5>Total Belanja</h5>
<h3 class="harga mb-3" id="totalAmount">Rp 0</h3>

<button type="submit" name="checkout_selected" class="btn btn-success w-100" id="checkoutBtn" disabled>
Checkout
</button>

</div>
</div>
</div>
</div>

<?php } ?>

</form>

</div>

</div>

<script>
// Select all
document.getElementById('selectAll').addEventListener('change', function() {
    document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = this.checked);
    updateTotal();
});

// Update total
function updateTotal() {
    let total = 0;
    document.querySelectorAll('.item-checkbox:checked').forEach(cb => {
        total += parseInt(cb.closest('tr').dataset.price);
    });

    document.getElementById('totalAmount').innerText = 
        'Rp ' + total.toLocaleString('id-ID');

    document.getElementById('checkoutBtn').disabled = total === 0;
}

// Checkbox change
document.querySelectorAll('.item-checkbox').forEach(cb => {
    cb.addEventListener('change', updateTotal);
});
</script>

<?php include 'includes/footer.php'; ?>