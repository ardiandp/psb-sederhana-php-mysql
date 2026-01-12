<?php
include 'config.php';

$hasil = null;
$error = '';

if (isset($_POST['cek_hasil'])) {
    $no_pendaftaran = mysqli_real_escape_string($conn, $_POST['no_pendaftaran']);
    
    $query = "SELECT p.*, u.matematika, u.bahasa_indonesia, u.bahasa_inggris, u.ipa, 
              u.total_nilai, h.status, h.keterangan, h.tanggal_pengumuman
              FROM pendaftar p
              INNER JOIN ujian u ON p.id = u.id_pendaftar
              LEFT JOIN hasil h ON p.id = h.id_pendaftar
              WHERE p.no_pendaftaran = '$no_pendaftaran'";
    
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $hasil = mysqli_fetch_assoc($result);
        if (!$hasil['status']) {
            $error = "Hasil seleksi belum diumumkan. Silakan cek kembali nanti.";
            $hasil = null;
        }
    } else {
        $error = "Nomor pendaftaran tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Hasil Seleksi</title>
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
        .result-card {
            border: 3px solid;
            border-radius: 15px;
            padding: 30px;
            margin-top: 20px;
        }
        .result-diterima {
            border-color: #28a745;
            background: #d4edda;
        }
        .result-tidak-diterima {
            border-color: #dc3545;
            background: #f8d7da;
        }
        .nilai-detail {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-container">
                    <div class="text-center mb-4">
                        <h2><i class="fas fa-bullhorn"></i> Pengumuman Hasil Seleksi</h2>
                        <p class="text-muted">Cek hasil penerimaan siswa baru</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-warning alert-dismissible fade show">
                            <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Form Cek Hasil -->
                    <form method="POST">
                        <div class="input-group mb-3">
                            <input type="text" name="no_pendaftaran" class="form-control form-control-lg" 
                                   placeholder="Masukkan Nomor Pendaftaran Anda" required>
                            <button type="submit" name="cek_hasil" class="btn btn-primary btn-lg">
                                <i class="fas fa-search"></i> Cek Hasil
                            </button>
                        </div>
                    </form>

                    <!-- Hasil -->
                    <?php if ($hasil): ?>
                        <div class="result-card <?= $hasil['status'] == 'Diterima' ? 'result-diterima' : 'result-tidak-diterima' ?>">
                            <div class="text-center mb-3">
                                <?php if ($hasil['status'] == 'Diterima'): ?>
                                    <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
                                    <h3 class="text-success">SELAMAT! ANDA DITERIMA</h3>
                                <?php else: ?>
                                    <i class="fas fa-times-circle fa-5x text-danger mb-3"></i>
                                    <h3 class="text-danger">MOHON MAAF</h3>
                                <?php endif; ?>
                            </div>

                            <hr>

                            <table class="table table-borderless mb-3">
                                <tr>
                                    <td width="180"><strong>Nomor Pendaftaran</strong></td>
                                    <td>: <?= $hasil['no_pendaftaran'] ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Lengkap</strong></td>
                                    <td>: <?= $hasil['nama_lengkap'] ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Asal Sekolah</strong></td>
                                    <td>: <?= $hasil['asal_sekolah'] ?></td>
                                </tr>
                            </table>

                            <div class="nilai-detail">
                                <h5 class="mb-3"><i class="fas fa-clipboard-list"></i> Detail Nilai Ujian</h5>
                                <table class="table table-sm">
                                    <tr>
                                        <td>Matematika</td>
                                        <td class="text-end"><strong><?= $hasil['matematika'] ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td>Bahasa Indonesia</td>
                                        <td class="text-end"><strong><?= $hasil['bahasa_indonesia'] ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td>Bahasa Inggris</td>
                                        <td class="text-end"><strong><?= $hasil['bahasa_inggris'] ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td>IPA</td>
                                        <td class="text-end"><strong><?= $hasil['ipa'] ?></strong></td>
                                    </tr>
                                    <tr class="table-active">
                                        <td><strong>TOTAL NILAI</strong></td>
                                        <td class="text-end"><strong class="fs-5"><?= $hasil['total_nilai'] ?></strong></td>
                                    </tr>
                                </table>
                            </div>

                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle"></i> <?= $hasil['keterangan'] ?>
                            </div>

                            <?php if ($hasil['status'] == 'Diterima'): ?>
                                <div class="alert alert-success">
                                    <strong>Informasi Selanjutnya:</strong><br>
                                    Silakan datang ke sekolah untuk melakukan daftar ulang dengan membawa:<br>
                                    - Fotocopy Ijazah dan SKHUN<br>
                                    - Fotocopy Kartu Keluarga<br>
                                    - Pas foto 3x4 (3 lembar)
                                </div>
                            <?php endif; ?>

                            <p class="text-muted text-center mt-3 mb-0">
                                <small>Tanggal Pengumuman: <?= date('d F Y H:i', strtotime($hasil['tanggal_pengumuman'])) ?> WIB</small>
                            </p>
                        </div>

                        <div class="d-grid mt-3">
                            <button onclick="window.print()" class="btn btn-secondary">
                                <i class="fas fa-print"></i> Cetak Hasil
                            </button>
                        </div>
                    <?php endif; ?>

                    <div class="d-grid mt-3">
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>