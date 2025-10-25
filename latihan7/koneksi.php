<?php 
    $host = "127.0.0.1";
    $username = "root";
    $password = "";
    $db = "latihan7";
    $port = 3306;

    $conn = mysqli_connect($host, $username, $password, $db, $port);

    if (!$conn) {
        die("Koneksi gagal: " . mysqli_connect_error());
    } else {
        echo "Koneksi berhasil!";
}
?>