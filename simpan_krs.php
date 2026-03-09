<?php

session_start();

include "config/koneksi.php";

/*
Mengambil ID mahasiswa dari session login
*/

$idMahasiswa = $_SESSION['id'];

$matkul = $_POST['matkul'];

/*
Looping array mata kuliah
yang dipilih mahasiswa
*/

foreach($matkul as $mk){

mysqli_query($conn,
"INSERT INTO krs(id_mahasiswa,id_matkul)
VALUES('$idMahasiswa','$mk')");

}

header("location:pages/krs.php");

?>