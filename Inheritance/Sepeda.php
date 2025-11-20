<?php

class Sepeda {
    public $pedal;
    public $gear;
    public $kecepatan;
    private $standar;

    public function __construct($pedal, $gear, $kecepatan){
        $this->pedal = $pedal;
        $this->gear = $gear;
        $this->kecepatan = $kecepatan;
    }

    public function remSepeda($nilaiPengereman){
        $this->kecepatan -= $nilaiPengereman;
    }

    public function tambahKecepatan($nilaiTambah){
        $this->kecepatan+=$nilaiTambah;
    }
}
?>