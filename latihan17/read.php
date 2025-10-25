<?php

include_once('koneksi.php');

$sql = mysqli_query($mysqli, "SELECT * FROM demo_crud ORDER BY id DESC");

if (mysqli_num_rows($sql) > 0) {
    echo "<table>"; 
    while ($row = mysqli_fetch_assoc($sql)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['nama'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>
                <button class='editBtn' data-id='" . $row['id'] . "' data-name='" . $row['nama'] . "' data-email='" . $row['email'] . "'>Ubah</button>
                <button class='deleteBtn' data-id='" . $row['id'] . "'>Hapus</button>
              </td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Belum ada data.";
}

?>