<?php
    class FinalWord {
        const phi = 3.17;

        public function KelilingLingkaran($jari){
            $keliling = 2 * self::phi * $jari;
            return $keliling;
        }

        public function LuasLingkaran($jari){
            $luas = self::phi * $jari * $jari;
            return $luas;
        }
    }

    class uji {
            public static function main(){
                $objFinal = new FinalWord();

                echo "keliling= ". $objFinal->KelilingLingkaran(2). "\n";
                echo "luas= ". $objFinal->LuasLingkaran(3). "\n";
            }
    }

    uji::main();
?>