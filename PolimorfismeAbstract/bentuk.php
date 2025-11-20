<?php
    abstract class bentuk2D{

        public abstract function cetakLuas();
    
        public abstract function cetakKeliling();
    
    }
    
    
    
    class bujurSangkar extends bentuk2D{
    
        private int $sisi;
    
        private int $luas;
    
        private int $keliling;
    
    
    
        public function __construct(int $sisi){
    
            $this->sisi = $sisi;
    
        }
    
    
    
        public function cetakLuas(){
    
            $this->luas = $this->sisi * $this->sisi;
    
            echo "Luas bujur sangkar adalah ". $this->luas. "\n";
    
        }
    
    
    
        public function cetakKeliling(){
    
            $this->keliling = 4*$this->sisi;
    
            echo "Keliling bujur sangkar adalah ". $this->keliling. "\n";
    
        }
    
    
    
    
    
    }
    
    
    
    class persegiPanjang extends bentuk2D{
    
        private int $panjang;
    
        private int $lebar;
    
        private float $luas;
    
        private int $keliling;
    
    
    
        public function __construct(int $panjang, int $lebar){
    
            $this->panjang = $panjang;
    
            $this->lebar = $lebar;
    
        }
    
    
    
        public function cetakLuas(){
    
            $this->luas = $this->panjang*$this->lebar;
    
            echo "Luas persegi panjang adalah ". $this->luas. "\n";
    
        }
    
    
    
        public function cetakKeliling(){
    
            $this->keliling = 2*($this->panjang + $this->lebar);
    
            echo "Keliling persegi panjang adalah ". $this->keliling."\n";
    
        }
    
        }
    
    
    
    
    
    class main {
    
        public static function main(){
    
            $kotak = new bujurSangkar(4);
    
            $kotakPanjang = new persegiPanjang(4,2);
    
            $kotak->cetakLuas();
    
            $kotak->cetakKeliling();
    
            $kotakPanjang->cetakLuas();
    
            $kotakPanjang->cetakKeliling();
    
        }
    
    }
    
    
    
    main::main();
?>