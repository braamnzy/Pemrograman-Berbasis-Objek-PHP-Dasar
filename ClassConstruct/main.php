<?php
require 'televisi.php';

class main{
    public static function main(){
        $tvFlat = new Televisi("Sharp", "3 Juta");
        $tvFlat->informasiTv();
        $tvFlat->hidupkanTv();
        $tvFlat->setChannel(1);
        echo "Televisi di-set pada channel: ". $tvFlat->getChannel(). "\n";
        $tvFlat->matikanTv();
    } 
}

main::main();

?>