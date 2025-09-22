<?php

    $x = 10; //global scope

    function mytest(){
        //using x inside this function will genterate an error.
        echo "<p>Variable x inside function is: $x</p>";
    }
    mytest();

    echo "<p>Variable x inside function is: $x</p>";


?>