<?php
/*
    Same operation may be behave differently in different classes
*/

// Base class
class Shape {
    public function area() {
        return 0; // Default implementation
    }
}

// Derived class: Circle
class Circle extends Shape {
    private $radius;
    public function __construct($radius) {
        $this->radius = $radius;
    }
    public function area() {
        return pi() * pow($this->radius, 2);
    }
}

// Derived class: Rectangle
class Rectangle extends Shape {
    private $width;
    private $height;
    public function __construct($width, $height) {
        $this->width = $width;
        $this->height = $height;
    }
    public function area() {
        return $this->width * $this->height;
    }
}

// Function that works with ANY Shape
function printArea(Shape $shape) {
    echo "Area: " . $shape->area() . "\n";
}

// Polymorphism in action
$shapes = [
    new Circle(5),
    new Rectangle(4, 6)
];

foreach ($shapes as $shape) {
    printArea($shape); // Same method name, different implementations
}

?>