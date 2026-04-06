<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Ecommerce</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ICON -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<!-- CUSTOM CSS -->
<link rel="stylesheet" href="assets/css/style.css">

<style>

body{
    font-family:'Poppins', sans-serif;
    background:#f5f5f5;
}

/* TOPBAR */
.topbar{
    background:#ee4d2d;
    color:white;
    font-size:13px;
    padding:6px 0;
    text-align:center;
}

/* HEADER */
.main-header{
    background:#ee4d2d;
    padding:12px 0;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

/* LOGO */
.logo{
    font-size:26px;
    font-weight:700;
    color:white;
}

.logo:hover{
    color:white;
}

/* SEARCH */
.search-box{
    border-radius:5px;
    height:40px;
    border:none;
}

.search-box:focus{
    box-shadow:none;
}

/* ICON */
.icon-btn{
    font-size:20px;
    color:white;
    margin-left:15px;
}

/* MENU */
.menu-bar{
    background:#ff6a3d;
    color:white;
    font-size:14px;
    padding:8px 0;
}

.menu-bar span{
    margin:0 15px;
    cursor:pointer;
}

.menu-bar span:hover{
    text-decoration:underline;
}

/* BUTTON */
.btn-light{
    border-radius:20px;
}

</style>

</head>

<body>

<!-- TOPBAR -->
<div class="topbar">
Eceran Harga Grosir, Terang Tanpa Batas
</div>

<!-- HEADER -->
<div class="main-header">
<div class="container d-flex justify-content-between align-items-center">

<!-- LOGO (CLICKABLE) -->
<a href="index.php" class="logo text-decoration-none">
🛒 LampuKita
</a>

<!-- SEARCH -->
<form class="d-flex w-50" method="GET" action="index.php">
<input class="form-control search-box" name="search" placeholder="Cari produk...">
<button class="btn btn-light ms-2">
<i class="bi bi-search"></i>
</button>
</form>

<!-- RIGHT MENU -->
<div class="d-flex align-items-center">

<!-- CART -->
<a href="cart.php" class="icon-btn text-decoration-none">
<i class="bi bi-cart"></i>
</a>

<?php if(isset($_SESSION['user'])){ ?>

<!-- AKUN -->
<a href="profile.php" class="btn btn-light btn-sm ms-3">
👤 Akun
</a>

<!-- LOGOUT -->
<a href="logout.php" class="btn btn-light btn-sm ms-2">
Logout
</a>

<?php } else { ?>

<a href="login.php" class="btn btn-light btn-sm ms-3">
Login
</a>

<?php } ?>

</div>

</div>
</div>

<!-- MENU -->
<div class="menu-bar text-center">
“Lagi Cari Lampu Berkualitas dengan Harga Terjangkau? Di LampuKita Aja!”
</div>

<div class="container mt-4">