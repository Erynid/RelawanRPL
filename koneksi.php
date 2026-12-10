<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_relawan";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi basis data gagal: " . mysqli_connect_error());
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function initials($nama) {
    $parts = preg_split('/\s+/', trim((string)$nama));
    if (empty($parts) || $parts[0] === '') return 'U';
    $first = strtoupper(substr($parts[0], 0, 1));
    $second = count($parts) > 1 ? strtoupper(substr(end($parts), 0, 1)) : '';
    return $first . $second;
}

function format_tanggal_id($tanggal) {
    if (!$tanggal) return '-';
    $bulan = [
        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des'
    ];
    $parts = explode('-', substr($tanggal, 0, 10));
    if (count($parts) !== 3) return e($tanggal);
    return ltrim($parts[2], '0') . ' ' . ($bulan[$parts[1]] ?? $parts[1]) . ' ' . $parts[0];
}
?>
