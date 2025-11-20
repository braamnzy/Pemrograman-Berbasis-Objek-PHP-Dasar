<?php

class Televisi {
    private $merk;
    private $harga;
    private $channel;

    public function __construct($merk, $harga){
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function setChannel($channel){
        $this->channel = $channel;
    }

    public function getChannel(){
        return $this->channel;
    }

    public function informasiTv(){
        echo "Televisi ". $this->merk. " harga ". $this->harga. "\n";
    }

    public function hidupkanTv(){
        echo "Televisi Hidup \n";
    }

    public function matikanTv(){
        echo "Televisi Mati \n";
    }
}
?>