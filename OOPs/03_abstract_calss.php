<?php

/*
    1. Abstract class contain ata least 1 abstract function
    2. Abstract class can not have object
    3. Abstract function : must declare but not implemented
    4. Abstract class, child class must contain abstract function
*/


abstract class Shape
{
    abstract public function area();    
}

class Circle extends Shape
{
    function area()
    {
        echo "Circle Area";
    }
}

$circle = new Circle();
$circle->area();

?>