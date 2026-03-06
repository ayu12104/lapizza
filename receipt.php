<?php
include "../config/koneksi.php";
session_start();

if(!isset($_GET['order_id'])){
   header("Location: receipt.php?order_id=".$order_id);
    exit;
}

$order_id = $_GET['order_id'];

$order = mysqli_query($conn, "SELECT * FROM orders WHERE id='$order_id'");
$data_order = mysqli_fetch_assoc($order);

$details = mysqli_query($conn, "
    SELECT order_detail.*, products.nama_produk 
    FROM order_detail 
    JOIN products ON order_detail.product_id = products.id
    WHERE order_id='$order_id'
");

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran - La Pizza</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
<style>
body{
    font-family:'Poppins', sans-serif;
    background: linear-gradient(135deg,#ffe0b2,#fff3e0,#ffffff);
    min-height:100vh;
}

.receipt-card{
    max-width:600px;
    margin:auto;
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    animation: fadeIn 0.6s ease-in-out;
}

.logo{
    font-size:28px;
    font-weight:600;
    color:#ff7043;
}

.table td{
    font-size:14px;
}

.total-box{
    font-size:18px;
    font-weight:600;
    color:#ff5722;
}

.btn-orange{
    background:#ff7043;
    border:none;
    color:white;
}

.btn-orange:hover{
    background:#f4511e;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

@media print{
    .no-print{
        display:none;
    }
    body{
        background:white;
    }
}
</style>

</head>
<body>

<div class="container py-5">
    <div class="receipt-card">
        
        <div class="text-center mb-4">
            <div class="logo">🍕 La Pizza</div>
            <small>Struk Pembayaran</small>
            <hr>
        </div>

        <p><strong>Nama:</strong> <?= $data_order['username']; ?></p>
        <p><strong>Tanggal:</strong> <?= $data_order['order_date']; ?></p>
        <p><strong>Status:</strong> <span class="badge bg-success">Lunas</span></p>

        <hr>

        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($details)): 
                    $subtotal = $row['price'] * $row['qty'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?= $row['nama_produk']; ?></td>
                    <td><?= $row['qty']; ?></td>
                    <td>Rp <?= number_format($subtotal,0,',','.'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <hr>

        <div class="d-flex justify-content-between total-box">
            <div>Total Bayar</div>
            <div>Rp <?= number_format($total,0,',','.'); ?></div>
        </div>

        <div class="text-center mt-4">
            <button onclick="window.print()" class="btn btn-orange no-print">
                🖨 Print Struk
            </button>
            <a href="dashboard.php" class="btn btn-secondary no-print">
                Kembali ke Dashboard
            </a>
        </div>

        <div class="text-center mt-4">
            <small>Terima kasih telah memesan di La Pizza 🍕</small>
        </div>

    </div>
</div>

</body>
</html>