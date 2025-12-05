<?php
include 'koneksi.php';

if($koneksi) {
    echo "<h2 style='color: green;'>✅ Koneksi Database BERHASIL!</h2>";
    echo "Host: localhost<br>";
    echo "Database: praktikum6<br>";
    echo "User: root<br>";
    
    // Test query
    $result = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
    $jumlah = mysqli_num_rows($result);
    echo "<br>Jumlah data mahasiswa: <b>$jumlah</b> baris";
} else {
    echo "<h2 style='color: red;'>❌ Koneksi Database GAGAL!</h2>";
    echo "Error: " . mysqli_connect_error();
}

mysqli_close($koneksi);
?>