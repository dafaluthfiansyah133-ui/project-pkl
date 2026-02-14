<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    // 1. Ambil data dari form dan bersihkan
    $nomor_surat   = mysqli_real_escape_string($conn, $_POST['nomor_surat']);
    $tanggal_surat = mysqli_real_escape_string($conn, $_POST['tanggal_surat']);
    $tujuan        = mysqli_real_escape_string($conn, $_POST['tujuan_surat']); // Input dari form
    $perihal       = mysqli_real_escape_string($conn, $_POST['perihal']);
    $keterangan    = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // 2. Proses Upload File
    $file_surat = $_FILES['file_surat']['name'];
    $nama_file_baru = "";
    if ($file_surat != "") {
        $nama_file_baru = date('dmYHis') . '-' . $file_surat;
        // Pastikan folder assets/files sudah ada
        move_uploaded_file($_FILES['file_surat']['tmp_name'], 'assets/files/' . $nama_file_baru);
    }

    // 3. QUERY INSERT (Sudah diganti menjadi 'tujuan')
    $query = "INSERT INTO keluar (nomor_surat, tanggal_surat, tujuan, perihal, keterangan, file_surat) 
              VALUES ('$nomor_surat', '$tanggal_surat', '$tujuan', '$perihal', '$keterangan',  '$nama_file_baru')";

    $hasil = mysqli_query($conn, $query);

    if ($hasil) {
        // Jika berhasil, balik ke halaman surat keluar
        header("Location: assets/user/keluarusr.php?status=sukses");
    } else {
        // Jika gagal, tampilkan error yang spesifik
        die("Gagal simpan! Error: " . mysqli_error($conn));
    }
}
?>