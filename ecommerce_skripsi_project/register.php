<?php
include 'config/database.php';
include 'includes/header.php';

if(isset($_POST['register'])){

$nama     = $conn->real_escape_string($_POST['nama']);
$email    = $conn->real_escape_string($_POST['email']);
$no_wa    = $conn->real_escape_string($_POST['no_wa']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// cek email sudah ada
$cek = $conn->query("SELECT * FROM users WHERE email='$email'");

if($cek->num_rows > 0){
    echo "<script>alert('Email sudah digunakan');</script>";
}else{

$checkColumn = $conn->query("SHOW COLUMNS FROM users LIKE 'no_wa'");
if($checkColumn->num_rows == 0){
    $conn->query("ALTER TABLE users ADD COLUMN no_wa VARCHAR(20) NULL");
}

$conn->query("INSERT INTO users(nama,email,password,no_wa,role)
VALUES('$nama','$email','$password','$no_wa','customer')");

echo "<script>alert('Registrasi berhasil'); window.location='login.php';</script>";

}
}
?>

<style>

/* CARD */
.auth-card{
    max-width:400px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* TITLE */
.auth-title{
    font-weight:600;
    text-align:center;
}

/* INPUT */
.form-control{
    border-radius:10px;
}

/* BUTTON */
.btn-auth{
    background:#ee4d2d;
    color:white;
    border:none;
    border-radius:10px;
}

.btn-auth:hover{
    background:#d84325;
}

</style>

<div class="container mt-5">

<div class="auth-card">

<h4 class="auth-title mb-4">📝 Daftar Akun</h4>

<form method="POST">

<input class="form-control mb-3" name="nama" placeholder="Nama lengkap" required>

<input class="form-control mb-3" name="email" type="email" placeholder="Email" required>

<input class="form-control mb-3" name="no_wa" type="text" placeholder="No. WhatsApp (contoh: 08123456789)">

<input class="form-control mb-3" name="password" type="password" placeholder="Password" required>

<button class="btn btn-auth w-100" name="register">
Daftar
</button>

</form>

<div class="text-center mt-3">
Sudah punya akun? <a href="login.php">Login</a>
</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>