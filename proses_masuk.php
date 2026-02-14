<?php
require 'function.php';

// Pastikan session sudah jalan untuk cek role
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validasi submit
if (!isset($_POST['simpan'])) {
    die('Akses tidak valid');
}

// Ambil data dengan proteksi SQL Injection
$nomor_surat   = mysqli_real_escape_string($conn, $_POST['nomor_surat']);
$tanggal_surat = mysqli_real_escape_string($conn, $_POST['tanggal_surat']);
$asal           = mysqli_real_escape_string($conn, $_POST['asal_surat']);
$tujuan        = mysqli_real_escape_string($conn, $_POST['tujuan_surat']); // Sinkron dengan database
$perihal       = mysqli_real_escape_string($conn, $_POST['perihal']);
$status        = mysqli_real_escape_string($conn, $_POST['status']);
$keterangan    = mysqli_real_escape_string($conn, $_POST['keterangan']);

// Logika upload file
$file_surat = '';
if (!empty($_FILES['file_surat']['name'])) {
    // Buat folder jika belum ada
    if (!is_dir('file_surat')) {
        mkdir('file_surat', 0777, true);
    }

    $nama_file_asli = $_FILES['file_surat']['name'];
    $ekstensi = pathinfo($nama_file_asli, PATHINFO_EXTENSION);
    
    // Nama file unik agar tidak menimpa file lama
    $file_surat = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $nama_file_asli);
    $target_path = 'file_surat/' . $file_surat;

    if (!move_uploaded_file($_FILES['file_surat']['tmp_name'], $target_path)) {
        die("Gagal mengupload berkas ke folder.");
    }
}

// Query insert
// Catatan: Pastikan kolom 'tujuan' di DB kamu memang namanya 'tujuan' 
// Jika di database namanya 'tujuan_surat', ubah 'tujuan' di bawah menjadi 'tujuan_surat'
$query = "
    INSERT INTO masuk 
    (nomor_surat, tanggal_surat, asal_surat, tujuan, perihal, keterangan, status, file_surat, jenis_surat)
    VALUES
    ('$nomor_surat', '$tanggal_surat', '$asal', '$tujuan', '$perihal', '$keterangan', '$status', '$file_surat', 'Surat Masuk')
";

$exec = mysqli_query($conn, $query);

// Redirect berdasarkan hasil dan role
if($exec){
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: assets/admin/masukadmin.php?pesan=sukses");
    } else {
        header("Location: assets/user/masukusr.php?pesan=sukses");
    }
} else {
    echo "Gagal menyimpan data ke database: " . mysqli_error($conn);
}
exit;
?>