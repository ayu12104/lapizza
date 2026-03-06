<?php
session_start();
include "config/koneksi.php";

if(isset($_POST['login'])){
    $username=$_POST['username'];
    $password=$_POST['password'];

    // cek admin
    $admin=mysqli_query($conn,"SELECT * FROM admin WHERE username='$username' AND password='$password'");
    if(mysqli_num_rows($admin)>0){
        $_SESSION['admin']=$username;
        header("Location: admin/dashboard.php");
        exit;
    }

    // cek user
    $user=mysqli_query($conn,"SELECT * FROM users WHERE username='$username' AND password='$password'");
    if(mysqli_num_rows($user)>0){
        $u=mysqli_fetch_array($user);
        $_SESSION['user']=$u['username'];
        $_SESSION['username']=$u['username'];
        header("Location: user/dashboard.php");
        exit;
    }

    echo "<script>alert('Login gagal!');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - La Pizza🍕</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

<form method="POST" class="card p-4 shadow" style="width:350px;">
<h3 class="text-center">Login</h3>
<input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<button name="login" class="btn btn-warning w-100">Login</button>
</form>

</body>
</html>