<?php
require 'mahasiswa.php';

class uji{
    public static function main(){

        $mhs1 = new Mahasiswa("Daplun", "H1L009002");
        $mhs1->cetakInformasi();
        $mhs2 = new Mahasiswa("Daplun", "H1L009002", "Purwokerto");
        $mhs2->cetakInformasi();
        $mhs2->setAlamat("Jogja");
        echo "\n--- Alamat mahasiswa 2 setelah di-set:\n". 
        $mhs2->getAlamat();
    }
}

uji::main();
?>