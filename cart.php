<?php
session_start();
include "../config/koneksi.php";

if(isset($_GET['aksi'])){
    $id=$_GET['id'];

    if($_GET['aksi']=="tambah"){
        $_SESSION['cart'][$id]++;
    }

    if($_GET['aksi']=="kurang"){
        $_SESSION['cart'][$id]--;
        if($_SESSION['cart'][$id]<=0){
            unset($_SESSION['cart'][$id]);
        }
    }

    if($_GET['aksi']=="hapus"){
        unset($_SESSION['cart'][$id]);
    }

    header("Location: cart.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Keranjang - La Pizza</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#FFB347,#FFF3B0,#ffffff);
}
.card{
    border-radius:20px;
    transition:0.3s;
}
.card:hover{
    transform:scale(1.02);
}
.total-box{
    background:white;
    padding:25px;
    border-radius:20px;
}
.qty-btn{
    width:35px;
}
</style>
</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">🛒 Keranjang Belanja</h2>

<?php if(empty($_SESSION['cart'])){ ?>
<div class="alert alert-warning">Keranjang masih kosong.</div>
<?php } else { ?>

<div class="card shadow p-4">

<table class="table text-center align-middle">
<thead class="table-warning">
<tr>
<th>Produk</th>
<th>Harga</th>
<th>Jumlah</th>
<th>Subtotal</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$total=0;
foreach($_SESSION['cart'] as $id=>$qty){
$data=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM products WHERE id='$id'"));
$subtotal=$data['harga']*$qty;
$total+=$subtotal;
?>

<tr>
<td><?= $data['nama_produk'] ?></td>
<td>Rp <?= number_format($data['harga']) ?></td>

<td>
<a href="?aksi=kurang&id=<?= $id ?>" class="btn btn-outline-dark btn-sm qty-btn">-</a>
<span class="mx-2"><?= $qty ?></span>
<a href="?aksi=tambah&id=<?= $id ?>" class="btn btn-outline-dark btn-sm qty-btn">+</a>
</td>

<td>Rp <?= number_format($subtotal) ?></td>

<td>
<button onclick="hapusItem(<?= $id ?>)" class="btn btn-danger btn-sm">
Hapus
</button>
</td>

</tr>

<?php } ?>

</tbody>
</table>
</div>

<div class="total-box shadow mt-4 text-center">
<h5>Total Belanja</h5>
<h2 id="totalAngka" class="text-success">Rp <?= number_format($total) ?></h2>

<a href="checkout.php" class="btn btn-success mt-3">Checkout</a>
<a href="dashboard.php" class="btn btn-outline-dark mt-3">Belanja Lagi</a>
</div>

<?php } ?>

</div>

<script>
// SweetAlert hapus
function hapusItem(id){
    Swal.fire({
        title: 'Yakin hapus produk?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result)=>{
        if(result.isConfirmed){
            window.location='?aksi=hapus&id='+id;
        }
    })
}

// Animasi angka total
let totalElement = document.getElementById("totalAngka");
if(totalElement){
    let angka = parseInt(totalElement.innerText.replace(/\D/g,''));
    let count = 0;
    let step = Math.ceil(angka/50);

    let interval = setInterval(()=>{
        count += step;
        if(count >= angka){
            count = angka;
            clearInterval(interval);
        }
        totalElement.innerText = "Rp " + count.toLocaleString("id-ID");
    },20);
}
</script>

</body>
</html>