<?php
require 'koneksi.php';
session_start();

$nomor   = $_POST['nomor_surat'];
$asal    = $_POST['asal_surat'];
$tanggal = $_POST['tanggal'];

// 1. SIMPAN SURAT MASUK
$insert = mysqli_query($conn, "
    INSERT INTO masuk (nomor_surat, asal_surat, tanggal)
    VALUES ('$nomor', '$asal', '$tanggal')
");

if ($insert) {

    // 2. BUAT NOTIFIKASI KHUSUS ADMIN
    mysqli_query($conn, "
        INSERT INTO notifikasi (judul, pesan, status, waktu, target_role)
        VALUES (
            'Surat Masuk Baru',
            'Ada surat masuk dari $asal (No: $nomor)',
            'belum',
            NOW(),
            'admin'
        )
    ");

    header("Location: index.php");
    exit;
}
