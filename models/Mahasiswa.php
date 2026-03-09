<?php

namespace Models;

/*
Class Mahasiswa merupakan turunan dari class User
dan menerapkan konsep OOP
*/

interface Crud{
    public function simpan();
    public function tampil();
}

class User{

    protected $nama;

    public function setNama($nama){
        $this->nama = $nama;
    }

}

class Mahasiswa extends User implements Crud{

    public function simpan(){
        echo "Data mahasiswa disimpan";
    }

    public function tampil(){
        echo "Menampilkan data mahasiswa";
    }

}

?>