<?php
session_start();
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">

<nav class="navbar navbar-dark bg-primary">
<div class="container-fluid">
<span class="navbar-brand">Sistem E-KRS</span>
</div>
</nav>

<div class="container mt-5">

<div class="container-box text-center">

<h2>Dashboard Mahasiswa</h2>

<p>Silahkan pilih menu</p>

<a href="matakuliah.php" class="btn btn-success m-2">
Ambil KRS
</a>

<a href="krs.php" class="btn btn-info m-2">
Lihat KRS
</a>

<a href="crud_matakuliah.php" class="btn btn-warning m-2">
Kelola Mata Kuliah
</a>

<a href="login.php" class="btn btn-danger m-2">
Logout
</a>

</div>

</div>