<?php 
    $input = $_GET['input'];

    if ($input % 3 == 0) {
        echo $input . " adalah bilangan kelipatan 3";
    } else {
        echo $input . " adalah bilangan bukan kelipatan 3";
    }
?>


