<?php

/* 
   File ini digunakan untuk membuat koneksi 
   antara program PHP dengan database MySQL
*/

$host = "localhost";
$user = "root";
$pass = "";
$db   = "ekrs";

$conn = mysqli_connect($host,$user,$pass,$db);

// Mengecek apakah koneksi berhasil
if(!$conn){
    die("Koneksi database gagal");
}

?>