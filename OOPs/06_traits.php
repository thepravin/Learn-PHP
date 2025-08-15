<?php

/*
    1. PHP doesn’t allow multiple inheritance (a class can only extend one parent class).

    2. Sometimes you want to share the same methods across unrelated classes.

    3. Traits let you group methods in a reusable unit and then “insert” them into any class.


   4.Key Points about Traits :

        -  Created with trait keyword.
        - Included in a class using use keyword.

        - Can contain:
            Methods
            Properties
            Abstract methods (force class to implement them)

        - can use multiple traits in a class:
        class MyClass {
            use TraitOne, TraitTwo;
        }

*/


trait Logger {
    public function log($msg) {
        echo "[LOG]: $msg\n";
    }
}

class User {
    use Logger; // Now User has log()
}

class Product {
    use Logger; // Now Product also has log()
}

$user = new User();
$user->log("User created <br>");

$product = new Product();
$product->log("Product added <br>");


/*
If two traits have the same method name, you must resolve the conflict using insteadof or as:
*/

trait A { function hello() { echo "A"; } }
trait B { function hello() { echo "B"; } }

class MyClass {
    use A, B {
        A::hello insteadof B; // Use A’s hello()
        B::hello as helloB;   // Keep B’s hello() under a new name
    }
}

$obj = new MyClass();
$obj->hello();
echo "<br>";
$obj->helloB();

?>