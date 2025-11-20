<?php

class BujurSangkar{
    public function hitungLuas(int $sisi){
        $luas = $sisi * $sisi;
        return $luas;
    }

    public function hitungKeliling(int $sisi){
        $keliling = $sisi * 4;
        return $keliling;
    }
}

class Persegi {
    public function hitungLuas(int $panjang, int $lebar){
        $luas = $panjang * $lebar;
        return $luas;
    }

    public function hitungKeliling(int $panjang, int $lebar){
        $keliling =  ((2 * $panjang) + (2 * $lebar));
        return $keliling;
    }
}

class uji {
    private int $x;
    public static function main(){
        $bujur = new BujurSangkar(0);
        $x = $bujur->hitungLuas(4);
        echo "luas bujur sangkar: ". $x. "\n";
        $x = $bujur->hitungKeliling(5);
        echo "keliling bujur sangkar: ". $x. "\n";

        $persegipanjang = new Persegi();
        $x = $persegipanjang->hitungLuas(6, 4);
        echo "luas persegi panjang: ". $x. "\n";
        $x = $persegipanjang->hitungKeliling(6,4);
        echo "keliling persegi panjang: ". $x. "\n";
    }
}

uji::main();

?>