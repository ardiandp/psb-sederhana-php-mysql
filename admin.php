<?php
include 'config.php';

$success = '';
$passing_grade = 250; // Nilai minimal kelulusan (dari total 400)

// Proses otomatis berdasarkan passing grade
if (isset($_POST['proses_otomatis'])) {
    // Hapus hasil lama
    mysqli_query($conn, "DELETE FROM hasil");
    
    // Ambil semua yang sudah ujian
    $query = "SELECT p.id, p.no_pendaftaran, p.nama_lengkap, u.total_nilai 
              FROM pendaftar p 
              INNER JOIN ujian u ON p.id = u.id_pendaftar 
              WHERE u.status_ujian = 'sudah'";
    $result = mysqli_query($conn, $query);
    
    $total_diterima = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $status = $row['total_nilai'] >= $passing_grade ? 'Diterima' : 'Tidak Diterima';
        $keterangan = $status == 'Diterima' ? 
            'Selamat! Anda diterima sebagai siswa baru.' : 
            'Mohon maaf, nilai Anda belum memenuhi standar kelulusan.';
        
        $query_insert = "INSERT INTO hasil (id_pendaftar, total_nilai, status, keterangan) 
                        VALUES ({$row['id']}, {$row['total_nilai']}, '$status', '$keterangan')";
        mysqli_query($conn, $query_insert);
        
        if ($status == 'Diterima') $total_diterima++;
    }
    
    $success = "Proses selesai! Total siswa diterima: $total_diterima";
}

// Data statistik
$query_stats = "SELECT 
                (SELECT COUNT(*) FROM pendaftar) as total_pendaftar,
                (SELECT COUNT(*) FROM ujian WHERE status_ujian = 'sudah') as sudah_ujian,
                (SELECT COUNT(*) FROM hasil WHERE status = 'Diterima') as diterima,
                (SELECT COUNT(*) FROM hasil WHERE status = 'Tidak Diterima') as tidak_diterima";
$stats = mysqli_fetch_assoc(mysqli_query($conn, $query_stats));

// Data lengkap
$query_data = "SELECT p.no_pendaftaran, p.nama_lengkap, u.status_ujian, u.total_nilai, h.status as status_hasil
               FROM pendaftar p 
               LEFT JOIN ujian u ON p.id = u.id_pendaftar
               LEFT JOIN hasil h ON p.id = h.id_pendaftar
               ORDER BY p.id DESC";
$data_lengkap = mysqli_query($conn, $query_data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola PSB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .admin-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .stat-number {
            font-size: 36px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="admin-container">
            <div class="text-center mb-4">
                <h2><i class="fas fa-cog"></i> Panel Admin</h2>
                <p class="text-muted">Kelola proses penerimaan siswa baru</p>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= $success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Statistik -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $stats['total_pendaftar'] ?></div>
                        <div>Total Pendaftar</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $stats['sudah_ujian'] ?></div>
                        <div>Sudah Ujian</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $stats['diterima'] ?></div>
                        <div>Diterima</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $stats['tidak_diterima'] ?></div>
                        <div>Tidak Diterima</div>
                    </div>
                </div>
            </div>

            <!-- Tombol Proses -->
            <div class="alert alert-info">
                <h5><i class="fas fa-info-circle"></i> Informasi</h5>
                <p class="mb-2">Passing Grade: <strong><?= $passing_grade ?></strong> (dari total 400)</p>
                <p class="mb-0">Siswa dengan nilai total >= <?= $passing_grade ?> akan diterima</p>
            </div>

            <form method="POST" onsubmit="return confirm('Proses penerimaan untuk semua siswa yang sudah ujian?')">
                <div class="d-grid mb-4">
                    <button type="submit" name="proses_otomatis" class="btn btn-success btn-lg">
                        <i class="fas fa-play"></i> Proses Penerimaan Otomatis
                    </button>
                </div>
            </form>

            <!-- Tabel Data -->
            <h5 class="mb-3">Data Lengkap Pendaftar</h5>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>No. Pendaftaran</th>
                            <th>Nama Lengkap</th>
                            <th>Status Ujian</th>
                            <th>Total Nilai</th>
                            <th>Status Hasil</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($data_lengkap)): ?>
                        <tr>
                            <td><?= $row['no_pendaftaran'] ?></td>
                            <td><?= $row['nama_lengkap'] ?></td>
                            <td>
                                <?= $row['status_ujian'] ? '<span class="badge bg-' . ($row['status_ujian'] == 'sudah' ? 'success' : 'warning') . '">' . strtoupper($row['status_ujian']) . '</span>' : '<span class="text-muted">Null</span>' ?>
                            </td>
                            <td class="text-center">
                                <?= $row['total_nilai'] > 0 ? $row['total_nilai'] : '-' ?>
                            </td>
                            <td>
                                <?php if ($row['status_hasil']): ?>
                                    <span class="badge bg-<?= $row['status_hasil'] == 'Diterima' ? 'success' : 'danger' ?>">
                                        <?= $row['status_hasil'] ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">Belum diproses</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-grid mt-4">
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>