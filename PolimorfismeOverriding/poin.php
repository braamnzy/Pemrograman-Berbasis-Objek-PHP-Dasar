<?php

class dasar {
    private int $x;

    public function __construct(int $x){
        $this->x = $x;
    }

    public function getX(){
        return $this->x;
    }

    public function tampilkanInformasi(){
        echo "Method dari class induk\n";
        echo "x=". $this->x. "\n"; 
    }
}

class turunan extends dasar{
    private int $y;

    public function __construct(int $x, int $y){
        parent::__construct($x);
        $this->y = $y;
    }

    public function tampilkanInformasi(){
        echo "Method dari class turunan\n"; 
        echo "nilai x=". + $this->getX(). "\n";
        echo "nilai y=". + $this->y. "\n";
    }
}

class main{
    public static function main(){
        $a = new dasar(3);
        $a->tampilkanInformasi();
        $b = new turunan(4,5);
        $b->tampilkanInformasi();
    }
}

main::main();

?>