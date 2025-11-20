<?php 
interface komputer {
    public function konekInternet(bool $konek);
    }

interface kontrolTv {
    public function hidupkan(bool $hidup);
    public function pindahChannel(int $channel);
    public function keraskanVolume(int $tambah);
    public function pelankanVolume(int $kurangi);
}

class televisi implements kontrolTv,komputer {
    private String $merek;
    private bool $hidup;
    private bool $konek;
    private $saluran=["RCTI","SCTV","INDOSIAR","TPI","ANTV,TRANSTV","TRANS7"];
    private int $volume=0;

    public function __construct(String $merek){ 
        $this->merek =$merek;
    }
    public function konekInternet(bool $konek) {
         $this->konek = $konek;
        if($this->konek == true){
            echo "TV terkoneksi Internet\n";
        }else{
            echo "TV tidak terkoneksi Internet\n";
        }
    }
    public function hidupkan(bool $hidup) {
      $this->hidup = $hidup;
      if($this->hidup == true){
         $this->hidup=true;
         echo "Televisi dihidupkan\n";
      }else{
            $this->hidup=false;
            echo "Televisi dimatikan\n";
    }
    }

    public function keraskanVolume(int $tambah) {
        if($this->hidup == true){
            $this->volume=$this->volume + $tambah;
            echo "volume menjadi ". $this->volume. "\n";
        }else{
            echo "Televisi dalam keadaan mati\n";
        }
    }
    public function pelankanVolume(int $kurangi) {
        if($this->hidup == true){
            $this->volume = $this->volume - $kurangi; 
            echo "volume di set ke ". $this->volume. "\n";
        }else{
            echo "Televisi dalam keadaan mati\n";
        }
    }
    public function pindahChannel(int $channel) {
        if($this->hidup == true){
            echo "TV menjadi". $this->saluran[$channel]. "\n";
        }else{
            echo "Televisi dalam keadaan mati\n";
        }
    } 
}

class Main {
    public static function main(){
    $GoogleTv=new televisi("Google");
    $GoogleTv->hidupkan(true);
    $GoogleTv->konekInternet(true);
    $GoogleTv->keraskanVolume(10);
    $GoogleTv->hidupkan(false);
    }
}

main::main();
?>