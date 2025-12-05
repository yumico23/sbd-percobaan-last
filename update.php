<?php
// Include file koneksi
include 'koneksi.php';

// Cek apakah ada parameter id di URL
if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Query untuk mengambil data mahasiswa berdasarkan id
    $query = "SELECT * FROM mahasiswa WHERE id = '$id'";
    $result = mysqli_query($koneksi, $query);
    
    // Cek apakah data ditemukan
    if(mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    } else {
        echo "<script>
                alert('Data tidak ditemukan!');
                window.location.href='index.php';
              </script>";
        exit;
    }
} else {
    echo "<script>
            alert('ID tidak valid!');
            window.location.href='index.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .container {
            max-width: 700px;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .page-header {
            border-bottom: 2px solid #ffc107;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h2 class="text-warning">
                ✏️ Edit Data Mahasiswa
            </h2>
            <p class="text-muted">Silakan perbarui data mahasiswa yang diperlukan</p>
        </div>

        <!-- Form Edit -->
        <form method="POST" action="" class="needs-validation" novalidate>
            <!-- Hidden field untuk ID -->
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

            <!-- NIM -->
            <div class="form-group">
                <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control" 
                       id="nim" 
                       name="nim" 
                       value="<?php echo htmlspecialchars($data['nim']); ?>"
                       placeholder="Masukkan NIM mahasiswa"
                       required>
                <div class="invalid-feedback">
                    NIM wajib diisi!
                </div>
            </div>

            <!-- Nama -->
            <div class="form-group">
                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control" 
                       id="nama" 
                       name="nama" 
                       value="<?php echo htmlspecialchars($data['nama']); ?>"
                       placeholder="Masukkan nama lengkap mahasiswa"
                       required>
                <div class="invalid-feedback">
                    Nama lengkap wajib diisi!
                </div>
            </div>

            <!-- Program Studi -->
            <div class="form-group">
                <label for="prodi" class="form-label">Program Studi <span class="text-danger">*</span></label>
                <select class="form-control" id="prodi" name="prodi" required>
                    <option value="">-- Pilih Program Studi --</option>
                    <option value="Teknik Informatika" <?php if($data['prodi'] == 'Teknik Informatika') echo 'selected'; ?>>Teknik Informatika</option>
                    <option value="Sistem Informasi" <?php if($data['prodi'] == 'Sistem Informasi') echo 'selected'; ?>>Sistem Informasi</option>
                    <option value="Teknik Komputer" <?php if($data['prodi'] == 'Teknik Komputer') echo 'selected'; ?>>Teknik Komputer</option>
                    <option value="Teknologi Informasi" <?php if($data['prodi'] == 'Teknologi Informasi') echo 'selected'; ?>>Teknologi Informasi</option>
                    <option value="Ilmu Komputer" <?php if($data['prodi'] == 'Ilmu Komputer') echo 'selected'; ?>>Ilmu Komputer</option>
                </select>
                <div class="invalid-feedback">
                    Program studi wajib dipilih!
                </div>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" 
                       class="form-control" 
                       id="email" 
                       name="email" 
                       value="<?php echo htmlspecialchars($data['email']); ?>"
                       placeholder="contoh@email.com"
                       required>
                <div class="invalid-feedback">
                    Email wajib diisi dengan format yang benar!
                </div>
            </div>

            <!-- Telepon -->
            <div class="form-group">
                <label for="telepon" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                <input type="tel" 
                       class="form-control" 
                       id="telepon" 
                       name="telepon" 
                       value="<?php echo htmlspecialchars($data['telepon']); ?>"
                       placeholder="08xxxxxxxxxx"
                       pattern="[0-9]{10,15}"
                       required>
                <div class="invalid-feedback">
                    Nomor telepon wajib diisi (10-15 digit angka)!
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="form-group mt-4">
                <button type="submit" name="update" class="btn btn-warning btn-lg">
                    💾 Update Data
                </button>
                <a href="index.php" class="btn btn-secondary btn-lg">
                    ↩️ Kembali
                </a>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS dan dependencies -->
    <script src="bootstrap/js/jquery-3.5.1.slim.min.js"></script>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <!-- Validasi Form -->
    <script>
        // Form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>
</body>
</html>

<?php
// Proses update data ketika form di-submit
if(isset($_POST['update'])) {
    // Ambil data dari form
    $id      = mysqli_real_escape_string($koneksi, $_POST['id']);
    $nim     = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $prodi   = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $email   = mysqli_real_escape_string($koneksi, $_POST['email']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    
    // Validasi data tidak boleh kosong
    if(!empty($nim) && !empty($nama) && !empty($prodi) && !empty($email) && !empty($telepon)) {
        // Query update data
        $query = "UPDATE mahasiswa SET 
                  nim = '$nim',
                  nama = '$nama',
                  prodi = '$prodi',
                  email = '$email',
                  telepon = '$telepon'
                  WHERE id = '$id'";
        
        // Eksekusi query
        if(mysqli_query($koneksi, $query)) {
            // Redirect ke index.php dengan pesan sukses
            echo "<script>
                    alert('Data mahasiswa berhasil diperbarui!');
                    window.location.href='index.php?pesan=update';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal memperbarui data: " . mysqli_error($koneksi) . "');
                  </script>";
        }
    } else {
        echo "<script>
                alert('Semua field wajib diisi!');
              </script>";
    }
}

// Tutup koneksi database
mysqli_close($koneksi);
?>