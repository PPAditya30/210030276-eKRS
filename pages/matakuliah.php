<?php
include "../config/koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM matakuliah");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">

<div class="container mt-5">

<div class="container-box">

<h3>Daftar Mata Kuliah</h3>

<form method="POST" action="../simpan_krs.php">

<table class="table table-bordered table-hover">

<tr class="table-primary">
<th>Pilih</th>
<th>Kode</th>
<th>Nama Mata Kuliah</th>
<th>SKS</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td class="text-center">
<input type="checkbox" name="matkul[]" value="<?php echo $row['id']; ?>">
</td>

<td><?php echo $row['kode_matkul']; ?></td>
<td><?php echo $row['nama_matkul']; ?></td>
<td class="text-center"><?php echo $row['sks']; ?></td>

</tr>

<?php } ?>

</table>

<button class="btn btn-primary">Simpan KRS</button>

<a href="dashboard.php" class="btn btn-secondary btn-back">
Kembali
</a>

</form>

</div>

</div>