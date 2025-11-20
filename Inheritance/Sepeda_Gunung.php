<?php

require 'Sepeda.php';

class SepedaGunung extends Sepeda{
    private $shockbreaker;
    private $lampu;
    private $tempatMinum;

    public function getShockbreaker(){
        return $this->shockbreaker;
    }

    public function getLampu(){
        return $this->lampu;
    }

    public function getTempatMinum(){
        return $this->tempatMinum;
    }

    public function setShockbreaker($shockbreaker){
        $this->shockbreaker = $shockbreaker;
    }

    public function setLampu($lampu){
        $this->lampu = $lampu;
    }

    public function setTempatMinum($tempatMinum){
        $this->tempatMinum = $tempatMinum;
    }
}

?>