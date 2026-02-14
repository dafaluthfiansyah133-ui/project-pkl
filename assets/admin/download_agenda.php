<?php
require '../../function.php';

// proteksi admin
if (!isset($_SESSION['log']) || $_SESSION['role'] !== 'admin') {
    die('Akses ditolak');
}

if (!isset($_GET['id'], $_GET['tipe'])) {
    die('Parameter tidak valid');
}

$id   = (int) $_GET['id'];
$tipe = $_GET['tipe'];

// ambil data
if ($tipe === 'Masuk') {
    $q = mysqli_query($conn,"
        SELECT 
            nomor_surat,
            tanggal_surat,
            asal_surat AS asal,
            tujuan,
            perihal,
            status,
            keterangan
        FROM masuk
        WHERE idmasuk = $id
        LIMIT 1
    ");
} else {
    $q = mysqli_query($conn,"
        SELECT 
            nomor_surat,
            tanggal_surat,
            '-' AS asal,
            tujuan,
            perihal,
            '' AS status,
            keterangan
        FROM keluar
        WHERE idkeluar = $id
        LIMIT 1
    ");
}

$data = mysqli_fetch_assoc($q);
if (!$data) die('Data tidak ditemukan');

/* ===============================
   BUAT GAMBAR (PNG)
================================ */

// ukuran canvas
$width  = 900;
$height = 520;

$img = imagecreatetruecolor($width, $height);

// warna
$white = imagecolorallocate($img, 255,255,255);
$black = imagecolorallocate($img, 0,0,0);
$gray  = imagecolorallocate($img, 100,100,100);

// background
imagefilledrectangle($img, 0, 0, $width, $height, $white);

// font bawaan
$font = 5;
$y = 30;
$line = 28;

// judul
imagestring($img, 5, 20, $y, "DETAIL AGENDA SURAT", $black);
$y += 40;

// isi data
$rows = [
    "Tipe"       => $tipe,
    "No Surat"   => $data['nomor_surat'],
    "Tanggal"    => date('d/m/Y', strtotime($data['tanggal_surat'])),
    "Asal"       => $data['asal'],
    "Tujuan"     => $data['tujuan'],
    "Perihal"    => $data['perihal'],
    "Status"     => $data['status'] ?: '-',
    "Keterangan" => $data['keterangan'] ?: '-',
];

foreach ($rows as $k => $v) {
    imagestring($img, $font, 20, $y, "$k :", $gray);
    imagestring($img, $font, 180, $y, $v, $black);
    $y += $line;
}

// header download
$filename = "Agenda_{$tipe}_{$data['nomor_surat']}.png";
header("Content-Type: image/png");
header("Content-Disposition: attachment; filename=\"$filename\"");

// output
imagepng($img);
imagedestroy($img);
exit;
