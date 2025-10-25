<?php 
    $input = $_GET['input'];

    for ($i = 1; $i <= $input; $i++) {
        if ($i == 1 || $i == $input) {
            echo "* ";
        } else {
            echo $i . " ";
        }
    }
?>


