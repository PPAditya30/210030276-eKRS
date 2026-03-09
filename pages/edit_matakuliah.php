<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM matakuliah WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$kode = $_POST['kode'];
$nama = $_POST['nama'];
$sks  = $_POST['sks'];

mysqli_query($conn,
"UPDATE matakuliah
SET kode_matkul='$kode',
nama_matkul='$nama',
sks='$sks'
WHERE id='$id'");

header("location:crud_matakuliah.php");

}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

<h3>Edit Mata Kuliah</h3>

<form method="POST">

<label>Kode Mata Kuliah</label>
<input class="form-control mb-2"
name="kode"
value="<?php echo $row['kode_matkul']; ?>">

<label>Nama Mata Kuliah</label>
<input class="form-control mb-2"
name="nama"
value="<?php echo $row['nama_matkul']; ?>">

<label>SKS</label>
<input class="form-control mb-2"
name="sks"
value="<?php echo $row['sks']; ?>">

<button class="btn btn-success" name="update">
Update
</button>

<a href="crud_matakuliah.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>