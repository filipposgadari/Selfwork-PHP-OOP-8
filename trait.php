<?php

trait Calculator{
    public function sum($a, $b) {
        return $a + $b;
    }
    
    public function sub($a, $b) {
        return $a - $b;
    }
    
    public function mul($a, $b) {
        return $a * $b;
    }
    
    public function div($a, $b) {
        return $a / $b;
    }
    
    public function sqr($a){
        return sqrt($a);
    }
}

class Rettangolo{

    use Calculator;

    public $b;
    public $h;

    public function __construct($b, $h){
        $this->b = $b;
        $this->h = $h;
    }

    //AREA -> b * h
    public function area(){
        return $this->mul($this->b, $this->h);
    }

    //PERIMETRO -> 2*B + 2*H
    public function perimetro(){
        $dueB = $this->mul(2, $this->b);
        $dueH = $this->mul(2, $this->h);
        return $this->sum($dueB, $dueH);
    }

    //DIAGONALE -> V h*2 + b*2(Tutto sotto radice)
    public function diagonale(){
        $b2 = $this->mul($this->b, $this->b);
        $h2 = $this->mul($this->h, $this->h);
        $somma = $this->sum($b2, $h2);
        return $this->sqr($somma);
    }
}

$rettangolo = new Rettangolo(2, 6);
echo "L'area è: " . $rettangolo->area() . "\n";
echo "Il perimetro è: " . $rettangolo->perimetro() . "\n";
echo "La radice è: " . $rettangolo->diagonale() . "\n";