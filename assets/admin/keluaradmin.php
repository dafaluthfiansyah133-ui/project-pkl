<?php
require '../../function.php';

/* =====================
   PROTEKSI LOGIN & ADMIN
===================== */
if (!isset($_SESSION['log']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

/* =====================
   HITUNG NOTIFIKASI (SYNC)
===================== */
$sm_unread = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM masuk WHERE deleted_at IS NULL AND status_baca=0")
);
$jumlah_notif = $sm_unread['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Input Surat Keluar - Admin | IASPRO</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../../css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; background:#f8f9fc; }
        .page-title { font-weight:700; color: #2c3e50; }
        
        /* Card Styling */
        .card { border:none; border-radius:15px; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1); }
        .card-header { 
            background: linear-gradient(45deg, #1cc88a, #13855c); /* Warna Hijau untuk Surat Keluar */
            border-radius:15px 15px 0 0 !important; 
            padding: 1.2rem;
        }

        /* Form Styling */
        .form-label { font-weight:600; color: #4e5e6a; font-size: 0.9rem; margin-bottom: 0.5rem; }
        .input-group-text { background-color: #f8f9fa; border-right: none; color: #1cc88a; }
        .form-control, .form-select { 
            border-radius: 10px; 
            padding: 0.6rem 1rem;
            border-left: none;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: none;
            border-color: #ced4da;
            background-color: #fff;
        }
        .input-group:focus-within .input-group-text {
            border-color: #1cc88a;
            color: #13855c;
        }
        .input-group:focus-within .form-control {
            border-color: #1cc88a;
        }

        .section-divider {
            display: flex;
            align-items: center;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            color: #1cc88a;
            margin: 2rem 0 1.5rem 0;
        }
        .section-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e3e6f0;
            margin-left: 1rem;
        }

        /* Buttons */
        .btn-action {
            border-radius: 10px;
            padding: 0.7rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-action:hover { transform: translateY(-2px); }

        /* Animation Notif */
        .pulse { animation: pulse-red 1.5s infinite; }
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        }

        /* File Upload Area */
        .upload-area {
            border: 2px dashed #d1d3e2;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            background: #fbfbfc;
            transition: all 0.3s;
        }
        .upload-area:hover { border-color: #1cc88a; background: #f4fffb; }
    </style>
</head>

<body class="sb-nav-fixed">

<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark shadow-sm">
    <a class="navbar-brand ps-3 fw-bold" href="index.php">
        IASPRO <span class="text-info">ADMIN</span>
    </a>
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>
    <ul class="navbar-nav ms-auto me-3">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-user-shield me-1"></i> Admin
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li><a class="dropdown-item text-danger" href="../../logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a></li>
            </ul>
        </li>
    </ul>
</nav>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark shadow">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Main</div>
                    <a class="nav-link" href="index.php">
                        <div class="sb-nav-link-icon text-info"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>
                    <div class="sb-sidenav-menu-heading">Manajemen Arsip</div>
                    <a class="nav-link" href="agendaadmin.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                        Agenda Surat
                    </a>
                    <a class="nav-link" href="masukadmin.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                        Surat Masuk
                    </a>
                    <a class="nav-link active" href="keluaradmin.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
                        Surat Keluar
                    </a>
                    <a class="nav-link d-flex justify-content-between align-items-center" href="notif_admin.php">
                        <span>
                            <div class="sb-nav-link-icon d-inline-block">
                                <i class="fas fa-bell text-warning"></i>
                            </div> Notifikasi
                        </span>
                        <?php if($jumlah_notif > 0): ?>
                            <span class="badge bg-danger rounded-pill pulse"><?= $jumlah_notif ?></span>
                        <?php endif; ?>
                    </a>
                    <hr class="mx-3 opacity-25">
                    <a class="nav-link text-danger" href="../../logout.php">
                        <div class="sb-nav-link-icon text-danger"><i class="fas fa-power-off"></i></div>
                        Logout
                    </a>
                </div>
            </div>
          
        </nav>
    </div>

    <div id="layoutSidenav_content">
        <main class="container-fluid px-4">
            <div class="mt-4 mb-4">
                <h2 class="page-title"><i class="fas fa-paper-plane text-success me-2"></i>Registrasi Surat Keluar</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active">Surat Keluar</li>
                    </ol>
                </nav>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow mb-5">
                        <div class="card-header text-white">
                            <h5 class="m-0 font-weight-bold"><i class="fas fa-file-export me-2"></i>Formulir Data Surat Keluar</h5>
                        </div>

                        <div class="card-body">
                            <form action="../../proses_keluar.php" method="POST" enctype="multipart/form-data">
                                
                                <div class="section-divider">Identitas Surat</div>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-7">
                                        <label class="form-label">Nomor Surat</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                            <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 005/OUT/2024" required>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label">Tanggal Keluar</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                            <input type="date" name="tanggal_surat" class="form-control" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="section-divider">Tujuan & Isi</div>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Tujuan / Penerima</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-paper-plane"></i></span>
                                            <input type="text" name="asal_surat" class="form-control" placeholder="Nama Instansi/Perusahaan Penerima" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Perihal / Subjek</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-heading"></i></span>
                                            <input type="text" name="perihal" class="form-control" placeholder="Perihal surat keluar" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Keterangan / Ringkasan Disposisi</label>
                                        <textarea name="disposisi" class="form-control" rows="3" style="border-left: 1px solid #ced4da;" placeholder="Catatan singkat atau tindak lanjut surat..."></textarea>
                                    </div>
                                </div>

                                <div class="section-divider">Klasifikasi & Lampiran</div>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <label class="form-label">Sifat Surat</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                                            <select name="status" class="form-select">
                                                <option value="Biasa">🟢 Biasa</option>
                                                <option value="Penting">🟡 Penting</option>
                                                <option value="Rahasia">🔴 Rahasia</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="upload-area">
                                            <label class="form-label d-block mb-2">Upload File Dokumen</label>
                                            <input type="file" name="file_surat" class="form-control" id="fileSurat" style="border-left: 1px solid #ced4da;">
                                            <div id="filePreview" class="small text-muted mt-2">
                                                <i class="fas fa-file-pdf me-1"></i> Format: PDF/JPG/PNG
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                                    <button type="reset" class="btn btn-light btn-action text-secondary">
                                        <i class="fas fa-undo me-2"></i>Reset
                                    </button>
                                    <div>
                                        <a href="index.php" class="btn btn-outline-secondary btn-action me-2">Batal</a>
                                        <button type="submit" name="simpan" class="btn btn-success btn-action shadow-sm px-5">
                                            <i class="fas fa-save me-2"></i>Simpan Surat Keluar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        
        <footer class="py-4 bg-white mt-auto border-top text-center small text-muted">
            IASPRO &copy; <?= date('Y'); ?> | Sistem Manajemen Arsip Profesional
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../js/scripts.js"></script>
<script>
    // Preview Nama File
    document.getElementById('fileSurat').addEventListener('change', function(){
        const preview = document.getElementById('filePreview');
        if(this.files.length > 0) {
            preview.innerHTML = `<span class="text-success fw-bold"><i class="fas fa-check-circle"></i> Berkas terpilih: ${this.files[0].name}</span>`;
        } else {
            preview.innerHTML = `<i class="fas fa-file-pdf me-1"></i> Format: PDF/JPG/PNG`;
        }
    });
</script>

</body>
</html>