<?php

// Menghubungkan file ini dengan koneksi database
include "../config/koneksi.php";

/*
Mengecek apakah tombol login ditekan
isset() digunakan untuk memastikan form sudah dikirim
*/
if(isset($_POST['login'])){

    // Mengambil data yang diinputkan oleh user pada form login
    $nim = $_POST['nim'];
    $password = $_POST['password'];

    /*
    Query untuk mengecek apakah NIM dan password
    sesuai dengan data yang ada di tabel mahasiswa
    */
    $query = mysqli_query($conn,
    "SELECT * FROM mahasiswa WHERE nim='$nim' AND password='$password'");

    // Mengambil hasil query dari database
    $data = mysqli_fetch_assoc($query);

    /*
    Jika data ditemukan maka login berhasil
    dan user akan diarahkan ke halaman dashboard
    */
    if($data){

        // Memulai session untuk menyimpan data login
        session_start();

        // Menyimpan ID mahasiswa ke dalam session
        $_SESSION['id']=$data['id'];

        // Mengarahkan user ke halaman dashboard
        header("location:dashboard.php");

    }else{

        // Jika data tidak ditemukan maka login gagal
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

<!-- Form Login -->
<form method="POST">

<input class="form-control mb-3" name="nim" placeholder="Masukkan NIM">

<input class="form-control mb-3" type="password" name="password" placeholder="Password">

<button class="btn btn-primary w-100" name="login">Login</button>

</form>

</div>

</div>