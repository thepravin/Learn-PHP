<?php // This is a php tag. If there is no html or other content below the php, we don't need to close the php tag.

    // Echo - Output strings, numbers, html
    echo 'Hello';
    echo 123;
    echo '<h1>Echo</h1>';

    // Print - Similar to echo, but a bit slower
    print 'Print';

    // print_r - gives a bit more info. Can be used to print arrays
    print_r('Print_r  ');
    print_r([1,2,3,4,5,6]);

    // var_dump - Even more info like data type and length
    var_dump('var_dump');
    var_dump([7,8,9,10]);
    var_dump(true);

    // var_export() - Similar to var_dump(). Outputs a string representation of variable 
    var_export('Var_export');


    /* ------------ Comments ------------ */

    // This is a single line comment

    /*
        * This is a multi-line comment
        *
        * It can be used to comment out a block of code
    */

    // If there is more content after the PHP, such as this file, you do need the ending tag. Otherwise you do not.

?>