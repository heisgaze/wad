<?php

include_once('koneksi.php');

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $sql = mysqli_query($mysqli, "DELETE from demo_crud where id = '$id'");

    if ($sql === TRUE) {
        echo "Data berhasil disimpan";
    } else {
        echo "Data tidak valid";
    }
}

?>