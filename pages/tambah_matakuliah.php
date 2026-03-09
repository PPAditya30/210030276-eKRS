<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

$kode = $_POST['kode'];
$nama = $_POST['nama'];
$sks  = $_POST['sks'];

mysqli_query($conn,
"INSERT INTO matakuliah(kode_matkul,nama_matkul,sks)
VALUES('$kode','$nama','$sks')");

header("location:crud_matakuliah.php");

}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

<h3>Tambah Mata Kuliah</h3>
<!-- Form Tambah Matakuliah -->
<form method="POST">

<label>Kode Mata Kuliah</label>
<input class="form-control mb-2" name="kode">

<label>Nama Mata Kuliah</label>
<input class="form-control mb-2" name="nama">

<label>SKS</label>
<input class="form-control mb-2" name="sks">

<button class="btn btn-primary" name="simpan">
Simpan
</button>

<a href="crud_matakuliah.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>