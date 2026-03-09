<?php
session_start();

include "../config/koneksi.php";

$id = $_SESSION['id'];

$query = mysqli_query($conn,

"SELECT matakuliah.nama_matkul,matakuliah.sks
FROM krs
JOIN matakuliah ON krs.id_matkul = matakuliah.id
WHERE id_mahasiswa='$id'");

?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">

<div class="container mt-5">

<div class="container-box">

<h3>KRS Saya</h3>

<table class="table table-striped">

<tr class="table-primary">
<th>Mata Kuliah</th>
<th>SKS</th>
</tr>

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<tr>

<td><?php echo $row['nama_matkul']; ?></td>
<td><?php echo $row['sks']; ?></td>

</tr>

<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">
Kembali ke Dashboard
</a>

</div>

</div>