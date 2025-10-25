<?php 
    include_once('koneksi.php');
    if (isset($_POST['name']) && isset($_POST['email'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $sql = mysqli_query($conn, "INSERT INTO demo_crud (nama, email) VALUES ('$name', '$email')");

        if ($sql == TRUE) {
            echo "data berhasil disimpan";
        }
    } else {
        echo "data tidak valid";
    }
?>