<?php

require 'car.php';

class mobilTruck extends mobil {
    private $bakPasir;
    private $gandengan;

    public function __construct($merek, $roda, $kursi, $transmisi, $bakPasir, $gandengan){
        parent::__construct($merek, $roda, $kursi, $transmisi);
        $this->bakPasir = $bakPasir;
        $this->gandengan = $gandengan;
    }

    public function tampilkanTruck(){
        echo "Mobil dengan merek: ". $this->getMerek();
        echo " mempunyai roda: ". $this->getRoda();
        echo " transmisi: ". $this->getTransmisi();
        echo " dilengkapi bak pasir: ". $this->bakPasir;
        echo " dilengkapi gandengan: ". $this->gandengan;
    }
}

?>