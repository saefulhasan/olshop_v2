<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user']['id'];

// ambil user
$user = $conn->query("SELECT * FROM users WHERE id='$id_user'")->fetch_assoc();

// Inisialisasi variabel
$cart_items = [];
$total = 0;
$is_from_cart = isset($_GET['from']) && $_GET['from'] == 'cart';
$is_selected_checkout = isset($_POST['checkout_selected']);

// Jika checkout dari selected items
if($is_selected_checkout){
    if(!isset($_POST['selected_items']) || empty($_POST['selected_items'])){
        echo "<script>alert('Pilih produk yang ingin dibeli'); window.location='index.php';</script>";
        exit;
    }
    
    $selected_ids = $_POST['selected_items'];
    $placeholders = str_repeat('?,', count($selected_ids) - 1) . '?';
    
    $stmt = $conn->prepare("
        SELECT cart.*, products.nama_produk, products.harga, products.gambar_produk, products.stok
        FROM cart
        JOIN products ON cart.id_produk = products.id_produk
        WHERE cart.id_user=? AND cart.id_cart IN ($placeholders)
    ");
    
    $params = array_merge([$id_user], $selected_ids);
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    $stmt->execute();
    $cart_data = $stmt->get_result();
    
    if($cart_data->num_rows == 0){
        echo "<script>alert('Produk tidak ditemukan'); window.location='index.php';</script>";
        exit;
    }

    while($item = $cart_data->fetch_assoc()){
        $cart_items[] = $item;
        $total += $item['harga'] * $item['jumlah'];
    }
}
// Jika checkout dari cart (semua item)
elseif($is_from_cart){
    $cart_data = $conn->query("
        SELECT cart.*, products.nama_produk, products.harga, products.gambar_produk, products.stok
        FROM cart
        JOIN products ON cart.id_produk = products.id_produk
        WHERE cart.id_user='$id_user'
    ");

    if($cart_data->num_rows == 0){
        echo "<script>alert('Keranjang kosong'); window.location='index.php';</script>";
        exit;
    }

    while($item = $cart_data->fetch_assoc()){
        $cart_items[] = $item;
        $total += $item['harga'] * $item['jumlah'];
    }
}
// Jika checkout single item
else {
    if(!isset($_GET['id'])){
        header("Location: index.php");
        exit;
    }

    $id_produk = $_GET['id'];
    $p = $conn->query("SELECT * FROM products WHERE id_produk='$id_produk'")->fetch_assoc();

    if(!$p){
        echo "Produk tidak ditemukan";
        exit;
    }

    // Ambil quantity dari parameter GET, default 1
    $jumlah = isset($_GET['qty']) ? intval($_GET['qty']) : 1;

    // Validasi quantity tidak boleh melebihi stok
    if($jumlah > $p['stok']){
        $jumlah = $p['stok'];
    }

    // Validasi quantity minimal 1
    if($jumlah < 1){
        $jumlah = 1;
    }

    $cart_items[] = [
        'id_produk' => $p['id_produk'],
        'nama_produk' => $p['nama_produk'],
        'harga' => $p['harga'],
        'gambar_produk' => $p['gambar_produk'],
        'jumlah' => $jumlah
    ];

    $total = $p['harga'] * $jumlah;
}
?>

<style>

.section-card{
    background:white;
    border-radius:16px;
    padding:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    margin-bottom:20px;
}

.harga{
    color:#ee4d2d;
    font-weight:700;
    font-size:20px;
}

.product-img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:10px;
}

.btn-checkout{
    background:#ee4d2d;
    border:none;
    border-radius:10px;
}

</style>

<div class="container mt-5">

<h4 class="mb-4">🧾 Checkout</h4>

<form method="POST">

<!-- PRODUK -->
<div class="section-card">
<h6>Produk <?php 
if($is_selected_checkout) echo '(' . count($cart_items) . ' item dipilih)';
elseif($is_from_cart) echo '(' . count($cart_items) . ' item)';
?></h6>

<?php foreach($cart_items as $item): ?>
<div class="d-flex align-items-center gap-3 mb-3">
<img src="uploads/<?= $item['gambar_produk']; ?>" class="product-img">

<div class="flex-grow-1">
<strong><?= $item['nama_produk']; ?></strong><br>
<span class="harga">Rp <?= number_format($item['harga']); ?> x <?= $item['jumlah'] ?> pcs</span><br>
<small class="text-muted">Subtotal: Rp <?= number_format($item['harga'] * $item['jumlah']); ?></small>
</div>
</div>
<?php endforeach; ?>

<hr>
<div class="text-end">
<strong>Total Keseluruhan: <span class="harga">Rp <?= number_format($total); ?></span></strong>
</div>
</div>

<!-- ALAMAT -->
<div class="section-card">
<h6>Alamat Pengiriman</h6>

<textarea name="alamat" class="form-control" required><?= $user['alamat']; ?></textarea>
</div>

<!-- PEMBAYARAN -->
<div class="section-card">
<h6>Metode Pembayaran</h6>

<select name="bank" class="form-control">
<option value="BCA">Transfer BCA</option>
<option value="BRI">Transfer BRI</option>
<option value="Mandiri">Transfer Mandiri</option>
</select>
</div>

<!-- TOTAL -->
<div class="section-card d-flex justify-content-between align-items-center">

<div>
<h6>Total Pembayaran</h6>
<h3 class="harga">Rp <?= number_format($total); ?></h3>
</div>

<button name="checkout" class="btn btn-checkout text-white px-4 py-2">
Buat Pesanan
</button>

</div>

</form>

</div>

<?php include 'includes/footer.php'; ?>

<?php
if(isset($_POST['checkout'])){

$alamat = $conn->real_escape_string($_POST['alamat']);
$bank   = $_POST['bank'];

// Cek schema id_order
$desc = $conn->query("DESCRIBE orders");
$idOrderType = null;
while($r = $desc->fetch_assoc()){
    if($r['Field'] == 'id_order'){
        $idOrderType = $r['Type'];
        break;
    }
}

$isIntPK = $idOrderType && stripos($idOrderType, 'int') !== false;

// 1. INSERT KE ORDERS
$alamatq = $conn->real_escape_string($alamat);
$bankq = $conn->real_escape_string($bank);

if($isIntPK){
    $insert_query = "INSERT INTO orders(id_user, tanggal_order, total_harga, status, metode_pembayaran, alamat_pengiriman) VALUES('" . $conn->real_escape_string($id_user) . "', NOW(), '$total', 'menunggu pembayaran', '$bankq', '$alamatq')";
} else {
    $id_order = generateId('orders', 'id_order');
    $insert_query = "INSERT INTO orders(id_order, id_user, tanggal_order, total_harga, status, metode_pembayaran, alamat_pengiriman) VALUES('" . $conn->real_escape_string($id_order) . "', '" . $conn->real_escape_string($id_user) . "', NOW(), '$total', 'menunggu pembayaran', '$bankq', '$alamatq')";
}

error_log("Insert Query: " . $insert_query);

$result = $conn->query($insert_query);
if(!$result){
    die("Error inserting order: " . $conn->error . " | Query: " . $insert_query);
}

if($isIntPK){
    $id_order = $conn->insert_id;
}

// Verifikasi
$verify_query = "SELECT id_order FROM orders WHERE id_order = '" . $conn->real_escape_string($id_order) . "'";
$verify = $conn->query($verify_query);
if($verify->num_rows == 0){
    die("Order not found after insert. ID: $id_order | Query: $verify_query | Last Error: " . $conn->error);
}

error_log("Order inserted successfully: $id_order");

// 2. INSERT KE ORDER_DETAIL untuk setiap item
foreach($cart_items as $item){
    $item_id = $conn->real_escape_string($item['id_produk']);
    $item_qty = intval($item['jumlah']);
    $item_harga = intval($item['harga']);
    
    $detail_query = "INSERT INTO order_detail(id_order, id_produk, qty, harga)
    VALUES('" . $conn->real_escape_string($id_order) . "', '$item_id', '$item_qty', '$item_harga')";
    
    error_log("Insert Detail Query: " . $detail_query);
    
    $result = $conn->query($detail_query);

    if(!$result){
        die("Error inserting order detail: " . $conn->error . " | Query: " . $detail_query);
    }
}

// 3. Hapus item dari cart setelah checkout berhasil
if($is_from_cart || $is_selected_checkout){
    if($is_selected_checkout && isset($_POST['selected_items'])){
        // Hapus hanya item yang dipilih
        $selected_ids = $_POST['selected_items'];
        $placeholders = str_repeat('?,', count($selected_ids) - 1) . '?';
        $stmt = $conn->prepare("DELETE FROM cart WHERE id_user=? AND id_cart IN ($placeholders)");
        $params = array_merge([$id_user], $selected_ids);
        $stmt->bind_param(str_repeat('s', count($params)), ...$params);
        $stmt->execute();
    } else {
        // Hapus semua item (untuk checkout semua)
        $conn->query("DELETE FROM cart WHERE id_user='$id_user'");
    }
}

// 4. REDIRECT KE UPLOAD PEMBAYARAN
echo "<script>
window.location='upload_pembayaran.php?id=$id_order';
</script>";
}
?>