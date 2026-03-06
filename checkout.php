<?php
session_start();
include "../config/koneksi.php";
if(!isset($_SESSION['user'])) header("Location: ../login.php");

$total=0;
$items=[];

if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $id=>$qty){
        $data=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM products WHERE id='$id'"));
        $subtotal=$data['harga']*$qty;
        $total+=$subtotal;
        $items[]=[
            'nama'=>$data['nama_produk'],
            'harga'=>$data['harga'],
            'qty'=>$qty,
            'subtotal'=>$subtotal
        ];
    }
}

if(isset($_POST['bayar'])){

    $jarak=$_POST['jarak'];
    $metode=$_POST['metode'];
    $bayar=$_POST['uang'];

    $ongkir=0;
    if($metode=="COD"){
        if($jarak<=4){
            $ongkir=5000;
        } else{
            $ongkir=5000 + (ceil(($jarak-4))*2000);
        }
    }

    $grand=$total+$ongkir;
    $kembalian=$bayar-$grand;

    // 1️⃣ Simpan ke tabel orders (WAJIB kolom sesuai struktur database kamu)
    mysqli_query($conn,"INSERT INTO orders 
        (username,total_price,ongkir,metode,bayar,kembalian,order_date)
        VALUES 
        ('".$_SESSION['user']."','$grand','$ongkir','$metode','$bayar','$kembalian',NOW())");

    // 2️⃣ Ambil ID order terakhir
    $order_id = mysqli_insert_id($conn);

    // 3️⃣ Simpan detail produk ke order_detail
    foreach($_SESSION['cart'] as $id=>$qty){
        $data=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM products WHERE id='$id'"));
        $harga=$data['harga'];

        mysqli_query($conn,"INSERT INTO order_detail
            (order_id,product_id,qty,price)
            VALUES
            ('$order_id','$id','$qty','$harga')");
    }

    // 4️⃣ Kosongkan keranjang
    unset($_SESSION['cart']);
    header("Location: receipt.php?order_id=".$order_id);
exit;

$grand=$total+$ongkir;
$kembalian=$bayar-$grand;

mysqli_query($conn,"INSERT INTO orders VALUES(NULL,'".$_SESSION['user']."','$grand','$ongkir','$metode','$bayar','$kembalian',NOW())");

    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
    Swal.fire({
        title:'Pembayaran Berhasil!',
        html:'Total Bayar: Rp ".number_format($grand)."<br>Kembalian: Rp ".number_format($kembalian)."',
        icon:'success'
    }).then(()=>{window.location='dashboard.php';});
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout - La Pizza</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#FFB347,#FFF3B0,#ffffff);
}

.card{
    border-radius:20px;
    border:none;
}

.summary-item{
    font-size:14px;
}

.total-price{
    font-size:22px;
    font-weight:600;
    color:#e65100;
}
</style>
</head>

<body>

<div class="container mt-5 mb-5">
<h2 class="mb-4">💳 Checkout</h2>

<div class="row">

<!-- RINGKASAN -->
<div class="col-md-6">
<div class="card shadow p-4">
<h5>Ringkasan Pesanan</h5>
<hr>

<?php foreach($items as $item){ ?>
<div class="d-flex justify-content-between summary-item mb-2">
<span><?= $item['nama'] ?> (x<?= $item['qty'] ?>)</span>
<span>Rp <?= number_format($item['subtotal']) ?></span>
</div>
<?php } ?>

<hr>
<div class="d-flex justify-content-between total-price">
<span>Total Produk</span>
<span id="totalProduk">Rp <?= number_format($total) ?></span>
</div>

<div class="d-flex justify-content-between mt-2">
<span>Ongkir</span>
<span id="ongkir">Rp 0</span>
</div>

<hr>

<div class="d-flex justify-content-between total-price">
<span>Total Bayar</span>
<span id="grandTotal">Rp <?= number_format($total) ?></span>
</div>

</div>
</div>

<!-- FORM -->
<div class="col-md-6">
<div class="card shadow p-4">
<h5>Metode Pembayaran</h5>
<form method="POST">

<label>Metode</label>
<select name="metode" id="metode" class="form-control mb-3" required>
<option value="Tunai">Tunai</option>
<option value="COD">COD</option>
<option value="Transfer">Transfer</option>
</select>

<label>Jarak (KM - jika COD)</label>
<input type="number" name="jarak" id="jarak" class="form-control mb-3" value="0">

<label>Uang Bayar</label>
<input type="number" name="uang" class="form-control mb-3" required>

<button name="bayar" class="btn btn-success w-100">Bayar Sekarang</button>

</form>
</div>
</div>

</div>
</div>

<script>
let totalProduk = <?= $total ?>;

function hitungTotal(){
    let metode = document.getElementById("metode").value;
    let jarak = parseInt(document.getElementById("jarak").value) || 0;
    let ongkir = 0;

    if(metode=="COD"){
        if(jarak<=4){
            ongkir=5000;
        } else{
            ongkir=5000 + ((jarak-4)*2000);
        }
    }

    document.getElementById("ongkir").innerText = "Rp " + ongkir.toLocaleString("id-ID");

    let grand = totalProduk + ongkir;

    document.getElementById("grandTotal").innerText = "Rp " + grand.toLocaleString("id-ID");
}

document.getElementById("metode").addEventListener("change",hitungTotal);
document.getElementById("jarak").addEventListener("input",hitungTotal);
</script>

</body>
</html>