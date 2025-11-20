<?php
class Mahasiswa{
    private $nama;
    private $NIM;
    private $alamat;
    private $umur;
    private $jurusan;

    //php tidak dapat membuat mutiple construct
    public function __construct($nama=null, $NIM=null, $alamat=null, $umur=null, $jurusan=null){
        $this->nama = $nama;
        $this->NIM = $NIM;
        $this->alamat = $alamat;
        $this->umur = $umur;
        $this->jurusan = $jurusan;
    }
    
    public function getNIM(){
        return $this->NIM;
    }

    public function getNama(){
        return $this->nama;
    }

    public function setNama($nama){
        $this->nama = $nama;
    }

    public function setNIM($NIM){
        $this->NIM = $NIM;
    }

    public function setAlamat($alamat){
        $this->alamat = $alamat;
    }

    public function getAlamat(){
        return $this->alamat;
    }

    public function cetakInformasi(){
        echo 
        "\n=== Informasi Mahasiswa === \n".
        "NIM Mahasiswa ". $this->NIM. 
        " adalah ". $this->nama. "\n".
        "umur: ". $this->umur. "\n".
        "alamat: ". $this->alamat. "\n".
        "jurusan: ". $this->jurusan ."\n";
    }
}

?>