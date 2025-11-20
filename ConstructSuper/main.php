<?php

require 'carTruck.php';

class uji{
    public static function main(){
        $Hino = new mobilTruck("HINO", 4, 2, 5, 1, 1);
        $Hino->tampilkanTruck();
    }
}

uji::main();
?>