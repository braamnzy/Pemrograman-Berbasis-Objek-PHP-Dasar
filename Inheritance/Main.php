<?php
require 'Sepeda_Gunung.php';
class Uji{
    public static function main(){
        $Poligon = new SepedaGunung(1, 2, 40);
        $Poligon->setLampu(1);
        $Poligon->setShockbreaker(2);
        $Poligon->setTempatMinum(1);
        echo "--- Informasi Sepeda ---".
        "\nJumlah gear: ". $Poligon->gear. 
        "\nJumlah pedal: ". $Poligon->pedal.
        "\nKecepatan: ". $Poligon->kecepatan. 
        "\nLampu: ". $Poligon->getLampu(). 
        "\nShockbreaker: ". $Poligon->getShockbreaker();
    }
}

uji::main();
?>