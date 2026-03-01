<?php

trait Calculator
{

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

    public function __construct($_b, $_h)
    {
        $this->b = $_b;
        $this->h = $_h;
    }

    public function getArea(){
        return $this->mul($this->b, $this->h);
    }

    public function getPerimeter(){
        $sum = $this->sum($this->b, $this->h);
        $result = $this->mul($sum, 2);
        return $result;
    }

    public function getDiagonal(){
        $baseSquare = $this->b**2;
        $heightSquare = $this->h**2;
        $sum = $this->sum($baseSquare, $heightSquare);
        $result = $this->sqr($sum);
        return $result;
    }


}




$rettangolo = new Rettangolo(5,2);
echo $rettangolo->getArea() . "\n";
echo $rettangolo->getPerimeter() . "\n";
echo $rettangolo->getDiagonal() . "\n";