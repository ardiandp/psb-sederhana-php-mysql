<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'psb_sekolah');

// Koneksi Database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");

// Function untuk generate nomor pendaftaran
function generateNoPendaftaran($conn) {
    $year = date('Y');
    $query = "SELECT no_pendaftaran FROM pendaftar WHERE no_pendaftaran LIKE 'PSB$year%' ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $lastNo = intval(substr($row['no_pendaftaran'], -3));
        $newNo = $lastNo + 1;
    } else {
        $newNo = 1;
    }
    
    return 'PSB' . $year . str_pad($newNo, 3, '0', STR_PAD_LEFT);
}
?>