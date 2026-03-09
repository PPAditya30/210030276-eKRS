<?php
include "../config/koneksi.php";

if(isset($_POST['login'])){

$nim = $_POST['nim'];
$password = $_POST['password'];

$query = mysqli_query($conn,
"SELECT * FROM mahasiswa WHERE nim='$nim' AND password='$password'");

$data = mysqli_fetch_assoc($query);

if($data){

session_start();
$_SESSION['id']=$data['id'];

header("location:dashboard.php");

}else{
echo "<script>alert('Login gagal')</script>";
}

}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh">

<div class="container-box col-md-4">

<h3 class="text-center mb-4">E-KRS</h3>
<h5 class="text-center">Silakan Login</h5>

<form method="POST">

<input class="form-control mb-3" name="nim" placeholder="Masukkan NIM">

<input class="form-control mb-3" type="password" name="password" placeholder="Password">

<button class="btn btn-primary w-100" name="login">Login</button>

</form>

</div>

</div>