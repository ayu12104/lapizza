<?php
session_start();
include "../config/koneksi.php";
if(!isset($_SESSION['user'])) header("Location: ../login.php");

if(isset($_GET['beli'])){
    $id=$_GET['beli'];
    $_SESSION['cart'][$id]=($_SESSION['cart'][$id]??0)+1;
}

$jumlah_item = 0;
if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $qty){
        $jumlah_item += $qty;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard - La Pizza</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Pacifico&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#FFB347,#FFF3B0,#ffffff);
    min-height:100vh;
}

.navbar-brand{
    font-family:'Pacifico',cursive;
    font-size:28px;
}

.hero{
    padding:40px 0;
}

.product-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    transition:0.4s;
}

.product-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 30px rgba(0,0,0,0.2);
}

.product-card img{
    height:200px;
    object-fit:cover;
    transition:0.4s;
}

.product-card:hover img{
    transform:scale(1.08);
}

.price{
    font-weight:600;
    font-size:18px;
    color:#e65100;
}

.floating-pizza{
    position:fixed;
    font-size:40px;
    opacity:0.06;
    animation:float 25s infinite linear;
}

@keyframes float{
    0%{transform:translateY(100vh) rotate(0deg);}
    100%{transform:translateY(-100vh) rotate(360deg);}
}
</style>
</head>

<body>

<div class="floating-pizza" style="left:10%">🍕</div>
<div class="floating-pizza" style="left:50%">🍕</div>
<div class="floating-pizza" style="left:80%">🍕</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
<div class="container">
<a class="navbar-brand">La Pizza</a>

<div>
<a href="cart.php" class="btn btn-success position-relative me-2">
🛒
<?php if($jumlah_item>0){ ?>
<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
<?= $jumlah_item ?>
</span>
<?php } ?>
</a>

<a href="../logout.php" class="btn btn-outline-danger">Logout</a>
</div>
</div>
</nav>

<!-- HERO -->
<div class="container hero text-center">
<h2>Halo, <?= $_SESSION['username']; ?> 👋</h2>
<p>Nikmati Pizza Lezat dengan Topping Premium dan Harga Terbaik!</p>
</div>

<!-- PRODUK -->
<div class="container pb-5">
<div class="row g-4">

<?php
$data=mysqli_query($conn,"SELECT * FROM products");
while($d=mysqli_fetch_array($data)){
?>

<div class="col-md-3">
<div class="card product-card shadow-sm">

<img src="../assets/images/<?= $d['gambar'] ?>">

<div class="card-body text-center">
<h5><?= $d['nama_produk'] ?></h5>
<p class="text-muted small"><?= $d['deskripsi'] ?></p>
<div class="price mb-2">Rp <?= number_format($d['harga']) ?></div>

<a href="?beli=<?= $d['id'] ?>" class="btn btn-warning w-100">
Tambah ke Keranjang
</a>
</div>

</div>
</div>

<?php } ?>

</div>
</div>

<!-- FOOTER -->
<div class="text-center pb-4">
E-Commer Ayu, Rasyifa, Mega untuk Memenuhi Tugas Mapel Informatika<br>
Create by Ayu, Rasyifa, Mega XII-10
</div>

</body>
</html>