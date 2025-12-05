<?php
// Include file koneksi
include 'koneksi.php';

// Query untuk mengambil semua data mahasiswa
$query = "SELECT * FROM mahasiswa ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - CRUD Application</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .page-header {
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h2 class="text-primary">
                <i class="bi bi-people-fill"></i> Data Mahasiswa
            </h2>
            <p class="text-muted">Sistem Informasi Akademik - Manajemen Data Mahasiswa</p>
        </div>

        <!-- Tombol Tambah Data -->
        <div class="mb-3">
            <a href="create.php" class="btn btn-primary">
                <span>➕</span> Tambah Data Mahasiswa
            </a>
        </div>

        <!-- Alert jika ada pesan -->
        <?php if(isset($_GET['pesan'])): ?>
            <?php if($_GET['pesan'] == "simpan"): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> Data mahasiswa berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php elseif($_GET['pesan'] == "update"): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> Data mahasiswa berhasil diperbarui.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php elseif($_GET['pesan'] == "hapus"): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> Data mahasiswa berhasil dihapus.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Tabel Data -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="15%">NIM</th>
                        <th width="20%">Nama</th>
                        <th width="15%">Program Studi</th>
                        <th width="20%">Email</th>
                        <th width="12%">Telepon</th>
                        <th width="13%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if(mysqli_num_rows($result) > 0):
                        while($data = mysqli_fetch_assoc($result)): 
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($data['nim']); ?></td>
                            <td><?php echo htmlspecialchars($data['nama']); ?></td>
                            <td><?php echo htmlspecialchars($data['prodi']); ?></td>
                            <td><?php echo htmlspecialchars($data['email']); ?></td>
                            <td><?php echo htmlspecialchars($data['telepon']); ?></td>
                            <td class="text-center">
                                <a href="update.php?id=<?php echo $data['id']; ?>" 
                                   class="btn btn-sm btn-warning" 
                                   title="Edit Data">
                                    ✏️ Edit
                                </a>
                                <a href="delete.php?id=<?php echo $data['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                                   title="Hapus Data">
                                    🗑️ Hapus
                                </a>
                            </td>
                        </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="alert alert-info mb-0">
                                    Tidak ada data mahasiswa. Silakan tambah data baru.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="mt-3 text-center text-muted">
            <small>© 2024 Sistem Basis Data - Praktikum 7</small>
        </div>
    </div>

    <!-- Bootstrap JS dan dependencies -->
    <script src="bootstrap/js/jquery-3.5.1.slim.min.js"></script>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Tutup koneksi database
mysqli_close($koneksi);
?>