<?php
include "../config/koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM matakuliah");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

<h3>Data Mata Kuliah</h3>

<a href="tambah_matakuliah.php" class="btn btn-primary mb-3">
Tambah Mata Kuliah
</a>

<table class="table table-bordered">

<tr class="table-primary">
<th>No</th>
<th>Kode</th>
<th>Nama Mata Kuliah</th>
<th>SKS</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $row['kode_matkul']; ?></td>
<td><?php echo $row['nama_matkul']; ?></td>
<td><?php echo $row['sks']; ?></td>

<td>

<a href="edit_matakuliah.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm">
Edit
</a>

<a href="hapus_matakuliah.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus data?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">
Kembali
</a>

</div>