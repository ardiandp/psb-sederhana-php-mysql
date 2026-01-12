<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penerimaan Siswa Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .hero {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }
        .menu-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .menu-icon {
            font-size: 50px;
            color: #667eea;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero text-center">
            <h1 class="mb-3"><i class="fas fa-graduation-cap"></i> Sistem Penerimaan Siswa Baru</h1>
            <p class="lead">SMA Harapan Bangsa - Tahun Ajaran 2025/2026</p>
        </div>

        <div class="row">
            <div class="col-md-4">
                <a href="pendaftaran.php" class="menu-card text-center">
                    <div class="menu-icon"><i class="fas fa-user-plus"></i></div>
                    <h4>Pendaftaran</h4>
                    <p class="text-muted">Daftar sebagai calon siswa baru</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="ujian.php" class="menu-card text-center">
                    <div class="menu-icon"><i class="fas fa-file-alt"></i></div>
                    <h4>Ujian</h4>
                    <p class="text-muted">Input nilai ujian calon siswa</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="pengumuman.php" class="menu-card text-center">
                    <div class="menu-icon"><i class="fas fa-bullhorn"></i></div>
                    <h4>Pengumuman</h4>
                    <p class="text-muted">Cek hasil seleksi penerimaan</p>
                </a>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <a href="data_pendaftar.php" class="menu-card text-center">
                    <div class="menu-icon"><i class="fas fa-users"></i></div>
                    <h4>Data Pendaftar</h4>
                    <p class="text-muted">Lihat semua data pendaftar</p>
                </a>
            </div>
            <div class="col-md-6">
                <a href="admin.php" class="menu-card text-center">
                    <div class="menu-icon"><i class="fas fa-cog"></i></div>
                    <h4>Admin</h4>
                    <p class="text-muted">Kelola proses penerimaan</p>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>