<?php
// Include file koneksi
include 'koneksi.php';

// Cek apakah ada parameter id di URL
if(isset($_GET['id'])) {
    // Ambil id dari URL dan amankan dari SQL Injection
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Query untuk menghapus data berdasarkan id
    $query = "DELETE FROM mahasiswa WHERE id = '$id'";
    
    // Eksekusi query
    if(mysqli_query($koneksi, $query)) {
        // Cek apakah ada data yang dihapus
        if(mysqli_affected_rows($koneksi) > 0) {
            // Redirect ke index.php dengan pesan sukses
            echo "<script>
                    alert('Data mahasiswa berhasil dihapus!');
                    window.location.href='index.php?pesan=hapus';
                  </script>";
        } else {
            // Data tidak ditemukan
            echo "<script>
                    alert('Data tidak ditemukan!');
                    window.location.href='index.php';
                  </script>";
        }
    } else {
        // Gagal menghapus data
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');
                window.location.href='index.php';
              </script>";
    }
} else {
    // Jika tidak ada parameter id
    echo "<script>
            alert('ID tidak valid!');
            window.location.href='index.php';
          </script>";
}

// Tutup koneksi database
mysqli_close($koneksi);
?>