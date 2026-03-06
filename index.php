<?php include "config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>La Pizza🍕</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="floating-pizza" style="left:10%">🍕</div>
<div class="floating-pizza" style="left:40%">🍕</div>
<div class="floating-pizza" style="left:70%">🍕</div>

<nav class="navbar navbar-expand-lg bg-white shadow">
<div class="container">
<a class="navbar-brand">La Pizza</a>
<div>
<a href="login.php" class="btn btn-warning">Login</a>
<a href="register.php" class="btn btn-outline-dark">Register</a>
</div>
</div>
</nav>

<div class="container mt-5">
<div class="row">
<?php
$data = mysqli_query($conn,"SELECT * FROM products");
while($d=mysqli_fetch_array($data)){
?>
<div class="col-md-3">
<div class="card shadow">
<img src="assets/images/<?php echo $d['gambar']; ?>" class="card-img-top">
<div class="card-body text-center">
<h5><?php echo $d['nama_produk']; ?></h5>
<p><?php echo $d['deskripsi']; ?></p>
<h6>Rp <?php echo number_format($d['harga']); ?></h6>
</div>
</div>
</div>
<?php } ?>
</div>
</div>

<div class="footer-text">
E-Commer Ayu, Rasyifa, Mega untuk Memenuhi Tugas Mapel Informatika<br>
Create by Ayu, Rasyfa, Mega XII-10
</div>

</body>
</html>