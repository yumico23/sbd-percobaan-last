<?php
// Konfigurasi koneksi database
$host = "localhost";      // Host database
$user = "root";           // Username database
$pass = "";               // Password database (kosong untuk default XAMPP)
$db   = "praktikum6";     // Nama database

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset ke utf8 untuk support karakter Indonesia
mysqli_set_charset($koneksi, "utf8");
?>