<?php
include "config/koneksi.php";

if(isset($_POST['daftar'])){
    $nama=$_POST['nama'];
    $jk=$_POST['jk'];
    $alamat=$_POST['alamat'];
    $wa=$_POST['wa'];

    $username=$nama;
    $password=$nama."2026";

    mysqli_query($conn,"INSERT INTO users VALUES(NULL,'$nama','$jk','$alamat','$wa','$username','$password')");

    echo "<script>alert('Registrasi berhasil! Username: $username | Password: $password');window.location='login.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

<form method="POST" class="card p-4 shadow" style="width:400px;">
<h3 class="text-center">Register</h3>
<input type="text" name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>
<select name="jk" class="form-control mb-2">
<option>Laki-Laki</option>
<option>Perempuan</option>
</select>
<textarea name="alamat" class="form-control mb-2" placeholder="Alamat"></textarea>
<input type="text" name="wa" class="form-control mb-2" placeholder="No WA">
<button name="daftar" class="btn btn-warning w-100">Daftar</button>
</form>

</body>
</html>