<?php

    function mytest() {
        static $a = 10;
        echo $a;
        $a++;
    }

    mytest();
    echo "<br>";
    mytest();
    echo "<br>";
    mytest();
    echo "<br>";
    mytest();
    echo "<br>";
    mytest();
    echo "<br>";
    mytest();


?>