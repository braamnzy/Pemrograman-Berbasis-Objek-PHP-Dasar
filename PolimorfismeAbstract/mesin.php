<?php

abstract class suatuMesin{
    private bool $hidup = false;
    private string $nama;
    public abstract function hidupkanMesin();
    public abstract function matikanMesin();
    public function __construct(String $nama) {
        $this->nama = $nama;
    }
    public function isHidup(){ 
        return $this->hidup;
    }
    public function setHidup(bool $hidup) {
    $this->hidup = $hidup;
    }

    public function getNama(){
        return $this->nama;
    }
} 

class mesinCuci extends suatuMesin{
    public function __construct(string $nama){ 
        parent::__construct($nama);
    }

    public function hidupkanMesin(){ 
        if($this->isHidup()){
            echo $this->getNama(). " sudah hidup\n"; 
        }else{
            $this->setHidup(true);
            echo $this->getNama() . " dihidupkan\n";
        }
    }

    public function matikanMesin(){ 
        if($this->isHidup()){
            $this->setHidup(false);
            echo $this->getNama(). " dimatikan\n"; 
        }else{
            $this->setHidup(true);
            echo $this->getNama() . " keadaan mati\n";
        }
    }
}

class Main {
    public static function main() {
    $Toshiba=new mesinCuci("Mesin cuci Toshiba");
    $Toshiba->hidupkanMesin();
    $Toshiba->hidupkanMesin();
    $Toshiba->matikanMesin();
    $Toshiba->matikanMesin();
    }
} 

main::main();
?>