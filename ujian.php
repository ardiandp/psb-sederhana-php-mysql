<?php
include 'config.php';

$success = '';
$error = '';
$data_pendaftar = null;

// Cari pendaftar
if (isset($_POST['cari'])) {
    $no_pendaftaran = mysqli_real_escape_string($conn, $_POST['no_pendaftaran']);
    
    $query = "SELECT p.*, u.status_ujian FROM pendaftar p 
              LEFT JOIN ujian u ON p.id = u.id_pendaftar 
              WHERE p.no_pendaftaran = '$no_pendaftaran'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $data_pendaftar = mysqli_fetch_assoc($result);
    } else {
        $error = "Nomor pendaftaran tidak ditemukan!";
    }
}

// Simpan nilai ujian
if (isset($_POST['simpan_nilai'])) {
    $id_pendaftar = mysqli_real_escape_string($conn, $_POST['id_pendaftar']);
    $matematika = mysqli_real_escape_string($conn, $_POST['matematika']);
    $bahasa_indonesia = mysqli_real_escape_string($conn, $_POST['bahasa_indonesia']);
    $bahasa_inggris = mysqli_real_escape_string($conn, $_POST['bahasa_inggris']);
    $ipa = mysqli_real_escape_string($conn, $_POST['ipa']);
    
    $total = $matematika + $bahasa_indonesia + $bahasa_inggris + $ipa;
    
    $query = "UPDATE ujian SET 
              matematika = $matematika,
              bahasa_indonesia = $bahasa_indonesia,
              bahasa_inggris = $bahasa_inggris,
              ipa = $ipa,
              total_nilai = $total,
              status_ujian = 'sudah',
              tanggal_ujian = NOW()
              WHERE id_pendaftar = $id_pendaftar";
    
    if (mysqli_query($conn, $query)) {
        $success = "Nilai ujian berhasil disimpan! Total Nilai: $total";
        $data_pendaftar = null;
    } else {
        $error = "Gagal menyimpan nilai: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Nilai Ujian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .form-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-container">
                    <div class="text-center mb-4">
                        <h2><i class="fas fa-file-alt"></i> Input Nilai Ujian</h2>
                        <p class="text-muted">Masukkan nilai ujian calon siswa</p>
                    </div>

                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?= $success ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Form Cari Pendaftar -->
                    <form method="POST" class="mb-4">
                        <div class="input-group">
                            <input type="text" name="no_pendaftaran" class="form-control" 
                                   placeholder="Masukkan Nomor Pendaftaran (contoh: PSB2025001)" required>
                            <button type="submit" name="cari" class="btn btn-primary">
                                <i class="fas fa-search"></i> Cari
                            </button>
                        </div>
                    </form>

                    <!-- Form Input Nilai -->
                    <?php if ($data_pendaftar): ?>
                        <div class="info-box">
                            <h5>Data Pendaftar</h5>
                            <table class="table table-sm mb-0">
                                <tr>
                                    <td width="150">Nomor Pendaftaran</td>
                                    <td>: <?= $data_pendaftar['no_pendaftaran'] ?></td>
                                </tr>
                                <tr>
                                    <td>Nama Lengkap</td>
                                    <td>: <?= $data_pendaftar['nama_lengkap'] ?></td>
                                </tr>
                                <tr>
                                    <td>Asal Sekolah</td>
                                    <td>: <?= $data_pendaftar['asal_sekolah'] ?></td>
                                </tr>
                                <tr>
                                    <td>Status Ujian</td>
                                    <td>: <span class="badge bg-<?= $data_pendaftar['status_ujian'] == 'sudah' ? 'success' : 'warning' ?>">
                                        <?= strtoupper($data_pendaftar['status_ujian']) ?>
                                    </span></td>
                                </tr>
                            </table>
                        </div>

                        <form method="POST">
                            <input type="hidden" name="id_pendaftar" value="<?= $data_pendaftar['id'] ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Matematika (0-100)</label>
                                <input type="number" name="matematika" class="form-control" 
                                       min="0" max="100" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Bahasa Indonesia (0-100)</label>
                                <input type="number" name="bahasa_indonesia" class="form-control" 
                                       min="0" max="100" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Bahasa Inggris (0-100)</label>
                                <input type="number" name="bahasa_inggris" class="form-control" 
                                       min="0" max="100" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">IPA (0-100)</label>
                                <input type="number" name="ipa" class="form-control" 
                                       min="0" max="100" required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="simpan_nilai" class="btn btn-success btn-lg">
                                    <i class="fas fa-save"></i> Simpan Nilai
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>

                    <div class="d-grid mt-3">
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>