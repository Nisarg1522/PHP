<?php

    function mytest(){
        $a = 10; // local scope
        echo "<p>Variable a inside function is : $a</p>";
    }
    mytest();

    // using a outside the function will generate an error

    echo "<p>Variable x outside function is : $a</p>";


?>