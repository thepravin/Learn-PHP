<?php

    /* ----------- Arrrays ----------- */

    /*
    If you need to store multiple values, you can use arrays. Arrays hold "elements"
    */

    // Simple array of numbers
    $numbers = [1, 2, 3, 4, 5];
    $length = count($numbers);

    echo "length of array : $length";

    // Simple array of strings
    $colors = ['red', 'blue', 'green'];
    //echo $colors[1];

    // Using array fuction
    $fruits = array('apple','orange','mango');
    //echo $fruits[1];

    // Outputting values from an array
    // echo $numbers[0];
    // echo $numbers[3] + $numbers[4];/

    /* ------ Associative Arrays ----- */

    /*
    Associative arrays allow us to use named keys to identify values.
    */

    $colors = [
    1 => 'red',
    12 => 'green',
    3 => 'blue',
    ];
    //  echo $colors[12];
    //  echo $colors[3];

    // Strings as keys
    $hex = [
    'red' => '#f00',
    'green' => '#0f0',
    'blue' => '#00f',
    ];

    //echo $hex['red'];
    //var_dump($hex);

    /* ---- Multi-dimensional arrays ---- */

    /*
    Multi-dimansional arrays are often used to store data in a table format.
    */

    // Single person
    $person1 = [
    'first_name' => 'Brad',
    'last_name' => 'Traversy',
    'email' => 'brad@gmail.com',
    ];

    // Array of people
    $people = [
    $person1, //   [...$person1]
    [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john@gmail.com',
    ],
    [
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@gmail.com',
    ],
    ];

    //var_dump($people);
    //print_r($people);

    // Accessing values in a multi-dimensional array
    //echo $people[2]['email'];

    // var_dump(json_encode($people));

?>