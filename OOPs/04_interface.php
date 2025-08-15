<?php

/*
    1. Interface support multiple inheritace
    2. Interface can only contain abstract function
    3. In interface we can't create member variables
    4. No constructor in Interface
    5. All functions must be public
*/

Interface A
{
    function test();
}

Interface C 
{
    function hello();
}

class B implements A, C
{
    function test(){echo "B <br>";}
    function hello(){echo "B hello <br>";}
}




?>