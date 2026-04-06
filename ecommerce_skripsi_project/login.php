<?php
session_start();
include 'config/database.php';

if(isset($_POST['login'])){

$email    = $conn->real_escape_string($_POST['email']);
$password = $_POST['password'];

$user = $conn->query("SELECT * FROM users WHERE email='$email'");

if($user->num_rows > 0){

$data = $user->fetch_assoc();

// 🔐 VERIFY PASSWORD (WAJIB)
if(password_verify($password, $data['password'])){

$_SESSION['user'] = $data;

// redirect sesuai role
if($data['role'] == "admin"){
    header("Location: admin/dashboard.php");
}else{
    header("Location: index.php");
}
exit;

}else{
    echo "<script>alert('Password salah');</script>";
}

}else{
    echo "<script>alert('Email tidak ditemukan');</script>";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#ee4d2d,#ff7a4d);
    font-family:'Poppins',sans-serif;
}

/* CARD */
.login-card{
    width:400px;
    padding:35px;
    border-radius:16px;
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
    background:white;
}

/* TITLE */
.login-title{
    font-weight:600;
    text-align:center;
    margin-bottom:25px;
}

/* INPUT */
.form-control{
    border-radius:10px;
}

/* BUTTON */
.btn-login{
    border-radius:10px;
    width:100%;
    background:#ee4d2d;
    border:none;
}

.btn-login:hover{
    background:#d84325;
}

/* LINK */
.register-link{
    text-align:center;
    margin-top:15px;
    font-size:14px;
}

</style>

</head>

<body>

<div class="login-card">

<h3 class="login-title">🔐 Login Account</h3>

<form method="POST">

<input class="form-control mb-3" name="email" type="email" placeholder="Masukkan Email" required>

<input class="form-control mb-3" name="password" type="password" placeholder="Masukkan Password" required>

<button class="btn btn-login" name="login">Login</button>

<div class="register-link">
Belum punya akun? <a href="register.php">Daftar</a>
</div>

</form>

</div>

</body>
</html>