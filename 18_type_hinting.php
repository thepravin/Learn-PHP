<?php 
/*
    - type hinting in PHP is just like giving PHP a heads up about what kind of value you expect in a function or method.

    - From PHP 7 onwards, type hints are strict if you enable declare(strict_types=1);
*/


declare(strict_types=1);

function addNumbers(int $a, int $b): int {
    return $a + $b;
}

echo addNumbers(5, 10); // 15
// addNumbers("5", "10"); // Error in strict mode


//-------------------- Array type hint ---------------------
function printNames(array $names) {
    foreach ($names as $name) {
        echo $name . PHP_EOL;
    }
}

printNames(["Pravin", "Ganesh", "Ravi"]);


//----------------------- Class type hint ------------------
// type hint a class name — only that class or its subclasses will be accepted.

class Shape {
    public function draw() {
        echo "Drawing shape";
    }
}

class Circle extends Shape {}

function renderShape(Shape $shape) {
    $shape->draw();
}

renderShape(new Circle()); // OK
// renderShape(new stdClass()); // Error


//------------------------ Nullabel type hint -------------------
function greet(?string $name) {
    echo $name ? "Hello $name" : "Hello Guest";
}

greet("Pravin"); // Hello Pravin
greet(null);     // Hello Guest

//---------------- Union Types (PHP 8+) ------------------------
// Allows multiple types for a single parameter.

function setId(int|string $id) {
    echo "ID: $id";
}

setId(101);
setId("PR-2025");

// --------------------- Return Type Hinting --------------------
// You can also type hint the return type.

function multiply(float $a, float $b): float {
    return $a * $b;
}

echo multiply(2.5, 4.0); // 10


?>


