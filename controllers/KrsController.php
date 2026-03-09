<?php

namespace Controllers;

class KrsController{

    private $conn;

    // constructor untuk menerima koneksi database
    public function __construct($db){
        $this->conn = $db;
    }

    // mengambil semua data mata kuliah
    public function getMatakuliah(){

        $query = mysqli_query($this->conn,"SELECT * FROM matakuliah");

        $data = array(); // array untuk menampung data

        while($row = mysqli_fetch_assoc($query)){
            $data[] = $row;
        }

        return $data;
    }

    // menyimpan KRS mahasiswa
    public function simpanKrs($idMahasiswa,$matkul){

        foreach($matkul as $mk){

            mysqli_query($this->conn,
            "INSERT INTO krs(id_mahasiswa,id_matkul)
            VALUES('$idMahasiswa','$mk')");

        }

    }

    // menampilkan KRS mahasiswa
    public function getKrsMahasiswa($id){

        $query = mysqli_query($this->conn,

        "SELECT matakuliah.nama_matkul,matakuliah.sks
        FROM krs
        JOIN matakuliah ON krs.id_matkul = matakuliah.id
        WHERE id_mahasiswa='$id'");

        $data = array();

        while($row = mysqli_fetch_assoc($query)){
            $data[] = $row;
        }

        return $data;
    }

}

?>