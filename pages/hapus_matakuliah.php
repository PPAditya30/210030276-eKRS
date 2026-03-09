<?php

include "../config/koneksi.php";

$id = $_GET['id'];

/* menghapus data berdasarkan ID */

mysqli_query($conn,
"DELETE FROM matakuliah WHERE id='$id'");

header("location:crud_matakuliah.php");

?>