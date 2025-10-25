<?php 
    $input = $_POST['input'];

    if ($input % 2 == 0) {
        echo $input . " adalah bilangan genap";
    } else {
        echo $input . " adalah bilangan ganjil";
    }
?>


