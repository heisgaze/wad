<?php 
    $input = $_POST['input'];

    for ($i = 1; $i <= $input; $i++) {
    if ($i == 1 || $i == $input) {
        echo $i . " ";
    } else {
        echo "* ";
    }
}
?>


