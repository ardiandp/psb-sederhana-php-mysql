<?php
include 'config.php';

$query = "SELECT p.*, u.status_ujian, u.total_nilai 
          FROM pendaftar p 
          LEFT JOIN ujian u ON p.id = u.id_pendaftar 
          ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .data-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="data-container">
            <div class="text-center mb-4">
                <h2><i class="fas fa-users"></i> Data Pendaftar Siswa Baru</h2>
                <p class="text-muted">Daftar lengkap calon siswa yang mendaftar</p>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="dataTable">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>No. Pendaftaran</th>
                            <th>Nama Lengkap</th>
                            <th>TTL</th>
                            <th>JK</th>
                            <th>Alamat</th>
                            <th>No. HP</th>
                            <th>Asal Sekolah</th>
                            <th>Status Ujian</th>
                            <th>Total Nilai</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= $row['no_pendaftaran'] ?></strong></td>
                            <td><?= $row['nama_lengkap'] ?></td>
                            <td><?= $row['tempat_lahir'] ?>, <?= date('d/m/Y', strtotime($row['tanggal_lahir'])) ?></td>
                            <td class="text-center"><?= $row['jenis_kelamin'] ?></td>
                            <td><?= $row['alamat'] ?></td>
                            <td><?= $row['no_hp'] ?></td>
                            <td><?= $row['asal_sekolah'] ?></td>
                            <td>
                                <span class="badge bg-<?= empty($row['status_ujian']) ? 'secondary' : ($row['status_ujian'] == 'sudah' ? 'success' : 'warning') ?>">
                                    <?= empty($row['status_ujian']) ? 'NULL' : strtoupper($row['status_ujian']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?= $row['total_nilai'] > 0 ? '<strong>' . $row['total_nilai'] . '</strong>' : '-' ?>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($row['tanggal_daftar'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-grid mt-4">
                <a href="index.php" class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>