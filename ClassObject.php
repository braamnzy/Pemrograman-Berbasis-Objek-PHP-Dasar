<?php
Class Orang {
    private $tahunUmur = 32;

    public function hitungUmur(): void {
        $hariUmur = $this->tahunUmur * 365;
        $detikUmur = $this->tahunUmur * 365 * 24 * 60 * 60;
        echo "umur anda adalah: ". $hariUmur. "hari\n";
        echo "umur anda adalah: ". $detikUmur. "detik\n";
    }
}

$o = new Orang();
$objOrang = new Orang();
$o->hitungUmur();
$objOrang->hitungUmur();