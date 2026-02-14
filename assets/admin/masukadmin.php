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
   LOGIKA NOTIFIKASI
===================== */
$query_notif = mysqli_query($conn, "SELECT COUNT(*) AS total FROM masuk WHERE deleted_at IS NULL AND status_baca=0");
$sm_unread = mysqli_fetch_assoc($query_notif);
$jumlah_notif = $sm_unread['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Masuk - Admin | IASPRO</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../../css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>

    <style>
        :root {
            --primary-gradient: linear-gradient(45deg, #4e73df, #224abe);
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background: #f8f9fc; 
        }

        .page-title { font-weight: 700; color: #2c3e50; }
        
        /* Card Styling */
        .card { 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1); 
        }
        .card-header { 
            background: var(--primary-gradient); 
            border-radius: 15px 15px 0 0 !important; 
            padding: 1.2rem;
        }

        /* Form Styling */
        .form-label { font-weight: 600; color: #4e5e6a; font-size: 0.9rem; }
        .input-group-text { background-color: #f8f9fa; border-right: none; color: #4e73df; }
        .form-control, .form-select { 
            border-radius: 10px; 
            padding: 0.6rem 1rem;
            border-left: none;
            transition: all 0.2s;
        }
        
        .input-group:focus-within .input-group-text {
            border-color: #86b7fe;
            color: #224abe;
        }
        .input-group:focus-within .form-control { border-color: #86b7fe; }

        /* Divider */
        .section-divider {
            display: flex;
            align-items: center;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            color: #4e73df;
            margin: 2rem 0 1.5rem 0;
            letter-spacing: 1px;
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
        .btn-action:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        /* Utilities */
        .pulse { animation: pulse-red 1.5s infinite; }
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        }

        .upload-area {
            border: 2px dashed #d1d3e2;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            background: #fbfbfc;
            cursor: pointer;
            transition: all 0.3s;
        }
        .upload-area:hover { border-color: #4e73df; background: #f4f6ff; }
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
                        <a class="nav-link active" href="masukadmin.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                            Surat Masuk
                        </a>
                        <a class="nav-link" href="keluaradmin.php">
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
                    <h2 class="page-title"><i class="fas fa-plus-circle text-primary me-2"></i>Registrasi Surat Masuk</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
                            <li class="breadcrumb-item active">Surat Masuk</li>
                        </ol>
                    </nav>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card mb-5">
                            <div class="card-header text-white">
                                <h5 class="m-0 font-weight-bold"><i class="fas fa-edit me-2"></i>Formulir Data Arsip</h5>
                            </div>

                            <div class="card-body p-4">
                                <form action="../../proses_masuk.php" method="POST" enctype="multipart/form-data">
                                    
                                    <div class="section-divider">Identitas Surat</div>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-7">
                                            <label class="form-label">Nomor Surat</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                                <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 001/ADM/2024" required>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Tanggal Surat</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                                <input type="date" name="tanggal_surat" class="form-control" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="section-divider">Alur Pengiriman</div>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label">Asal Instansi / Pengirim</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-building"></i></span>
                                                <input type="text" name="asal_surat" class="form-control" placeholder="Nama instansi asal" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Tujuan Internal / Penerima</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                                                <input type="text" name="tujuan_surat" class="form-control" placeholder="Bagian/Unit tujuan" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="section-divider">Isi Ringkas & Klasifikasi</div>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-8">
                                            <label class="form-label">Perihal / Subjek</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-heading"></i></span>
                                                <input type="text" name="perihal" class="form-control" placeholder="Inti isi surat" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Kategori Sifat</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                                <select name="status" class="form-select">
                                                    <option value="Biasa">🟢 Biasa</option>
                                                    <option value="Penting">🟡 Penting</option>
                                                    <option value="Rahasia">🔴 Rahasia</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Keterangan Tambahan (Opsional)</label>
                                            <textarea name="keterangan" class="form-control" rows="3" style="border-left: 1px solid #ced4da; border-radius:10px;" placeholder="Catatan kecil mengenai surat..."></textarea>
                                        </div>
                                    </div>

                                    <div class="section-divider">Digitalisasi Dokumen</div>
                                    <div class="upload-area mb-4" onclick="document.getElementById('fileSurat').click()">
                                        <label class="form-label d-block mb-3">Upload Scan Surat (PDF/JPG/PNG)</label>
                                        <div class="input-group w-75 mx-auto">
                                            <input type="file" name="file_surat" class="form-control" id="fileSurat" style="display:none;">
                                            <div class="btn btn-outline-primary w-100">Pilih File Dokumen</div>
                                        </div>
                                        <div id="filePreview" class="small text-muted mt-3">
                                            <i class="fas fa-cloud-upload-alt me-1"></i> Seret file atau klik untuk mengunggah
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                                        <button type="reset" class="btn btn-light btn-action text-secondary">
                                            <i class="fas fa-undo me-2"></i>Reset Form
                                        </button>
                                        <div>
                                            <a href="masukadmin.php" class="btn btn-outline-secondary btn-action me-2">Batal</a>
                                            <button type="submit" name="simpan" class="btn btn-primary btn-action shadow-sm px-5">
                                                <i class="fas fa-save me-2"></i>Simpan ke Arsip
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div><?php
require '../../function.php';

/* =====================
   PROTEKSI LOGIN & ADMIN
===================== */
if (!isset($_SESSION['log']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

/* =====================
   LOGIKA NOTIFIKASI
===================== */
$query_notif = mysqli_query($conn, "SELECT COUNT(*) AS total FROM masuk WHERE deleted_at IS NULL AND status_baca=0");
$sm_unread = mysqli_fetch_assoc($query_notif);
$jumlah_notif = $sm_unread['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Masuk - Admin | IASPRO</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../../css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>

    <style>
        :root { --primary-gradient: linear-gradient(45deg, #4e73df, #224abe); }
        body { font-family: 'Inter', sans-serif; background: #f8f9fc; }
        .page-title { font-weight: 700; color: #2c3e50; }
        .card { border: none; border-radius: 15px; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1); }
        .card-header { background: var(--primary-gradient); border-radius: 15px 15px 0 0 !important; padding: 1.2rem; }
        .form-label { font-weight: 600; color: #4e5e6a; font-size: 0.9rem; }
        .input-group-text { background-color: #f8f9fa; border-right: none; color: #4e73df; }
        .form-control, .form-select { border-radius: 10px; padding: 0.6rem 1rem; border-left: none; transition: all 0.2s; }
        .section-divider { display: flex; align-items: center; text-transform: uppercase; font-size: 0.75rem; font-weight: 700; color: #4e73df; margin: 2rem 0 1.5rem 0; letter-spacing: 1px; }
        .section-divider::after { content: ""; flex: 1; height: 1px; background: #e3e6f0; margin-left: 1rem; }
        .btn-action { border-radius: 10px; padding: 0.7rem 1.5rem; font-weight: 600; transition: all 0.3s; }
        .btn-action:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .upload-area { border: 2px dashed #d1d3e2; padding: 2rem; border-radius: 15px; text-align: center; background: #fbfbfc; cursor: pointer; transition: all 0.3s; }
        .upload-area:hover { border-color: #4e73df; background: #f4f6ff; }
        .pulse { animation: pulse-red 1.5s infinite; }
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        }
    </style>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark shadow-sm">
        <a class="navbar-brand ps-3 fw-bold" href="index.php">IASPRO <span class="text-info">ADMIN</span></a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <ul class="navbar-nav ms-auto me-3">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fas fa-user-shield me-1"></i> Admin</a>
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
                        <a class="nav-link" href="index.php"><div class="sb-nav-link-icon text-info"><i class="fas fa-tachometer-alt"></i></div> Dashboard</a>
                        <div class="sb-sidenav-menu-heading">Manajemen Arsip</div>
                        <a class="nav-link" href="agendaadmin.php"><div class="sb-nav-link-icon"><i class="fas fa-book"></i></div> Agenda Surat</a>
                        <a class="nav-link active" href="masukadmin.php"><div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div> Surat Masuk</a>
                        <a class="nav-link" href="keluaradmin.php"><div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div> Surat Keluar</a>
                        <a class="nav-link d-flex justify-content-between align-items-center" href="notif_admin.php">
                            <span><div class="sb-nav-link-icon d-inline-block"><i class="fas fa-bell text-warning"></i></div> Notifikasi</span>
                            <?php if($jumlah_notif > 0): ?>
                                <span class="badge bg-danger rounded-pill pulse"><?= $jumlah_notif ?></span>
                            <?php endif; ?>
                        </a>
                        <hr class="mx-3 opacity-25">
                        <a class="nav-link text-danger" href="../../logout.php"><div class="sb-nav-link-icon text-danger"><i class="fas fa-power-off"></i></div> Logout</a>
                    </div>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main class="container-fluid px-4">
                <div class="mt-4 mb-4">
                    <h2 class="page-title"><i class="fas fa-plus-circle text-primary me-2"></i>Registrasi Surat Masuk</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
                            <li class="breadcrumb-item active">Surat Masuk</li>
                        </ol>
                    </nav>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card mb-5">
                            <div class="card-header text-white">
                                <h5 class="m-0 font-weight-bold"><i class="fas fa-edit me-2"></i>Formulir Data Arsip</h5>
                            </div>
                            <div class="card-body p-4">
                                <form action="../../proses_masuk.php" method="POST" enctype="multipart/form-data">
                                    <div class="section-divider">Identitas Surat</div>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-7">
                                            <label class="form-label">Nomor Surat</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                                <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 001/ADM/2024" required>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Tanggal Surat</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                                <input type="date" name="tanggal_surat" class="form-control" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="section-divider">Alur Pengiriman</div>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label">Asal Instansi / Pengirim</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-building"></i></span>
                                                <input type="text" name="asal_surat" class="form-control" placeholder="Nama instansi asal" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Tujuan Internal / Penerima</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                                                <input type="text" name="tujuan_surat" class="form-control" placeholder="Bagian/Unit tujuan" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="section-divider">Isi Ringkas & Klasifikasi</div>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-8">
                                            <label class="form-label">Perihal / Subjek</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-heading"></i></span>
                                                <input type="text" name="perihal" class="form-control" placeholder="Inti isi surat" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Kategori Sifat</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                                <select name="status" class="form-select">
                                                    <option value="Biasa">🟢 Biasa</option>
                                                    <option value="Penting">🟡 Penting</option>
                                                    <option value="Rahasia">🔴 Rahasia</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Keterangan Tambahan (Opsional)</label>
                                            <textarea name="keterangan" class="form-control" rows="3" style="border-left: 1px solid #ced4da; border-radius:10px;" placeholder="Catatan kecil mengenai surat..."></textarea>
                                        </div>
                                    </div>

                                    <div class="section-divider">Digitalisasi Dokumen</div>
                                    <div class="upload-area mb-4" id="dropZone" onclick="document.getElementById('fileSurat').click()">
                                        <label class="form-label d-block mb-3">Upload Scan Surat (PDF/JPG/PNG)</label>
                                        <input type="file" name="file_surat" class="form-control" id="fileSurat" style="display:none;" accept=".pdf,.jpg,.jpeg,.png">
                                        <div class="btn btn-outline-primary w-50">Pilih File Dokumen</div>
                                        <div id="filePreview" class="small text-muted mt-3">
                                            <i class="fas fa-cloud-upload-alt me-1"></i> Klik untuk mengunggah berkas
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                                        <button type="reset" class="btn btn-light btn-action text-secondary"><i class="fas fa-undo me-2"></i>Reset Form</button>
                                        <div>
                                            <a href="masukadmin.php" class="btn btn-outline-secondary btn-action me-2">Batal</a>
                                            <button type="submit" name="simpan" class="btn btn-primary btn-action shadow-sm px-5"><i class="fas fa-save me-2"></i>Simpan ke Arsip</button>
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
        document.getElementById('fileSurat').addEventListener('change', function(){
            const preview = document.getElementById('filePreview');
            if(this.files.length > 0) {
                preview.innerHTML = `<div class="alert alert-success d-inline-block py-1 px-3 mb-0"><i class="fas fa-check-circle me-2"></i>${this.files[0].name}</div>`;
            } else {
                preview.innerHTML = `<i class="fas fa-cloud-upload-alt me-1"></i> Klik untuk mengunggah berkas`;
            }
        });
    </script>
</body>
</html>
            </main>
            
            <footer class="py-4 bg-white mt-auto border-top text-center small text-muted">
                IASPRO &copy; <?= date('Y'); ?> | Sistem Manajemen Arsip Profesional
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../js/scripts.js"></script>
    <script>
        // Update Label File Saat Dipilih
        document.getElementById('fileSurat').addEventListener('change', function(){
            const preview = document.getElementById('filePreview');
            if(this.files.length > 0) {
                preview.innerHTML = `
                    <div class="alert alert-success d-inline-block py-1 px-3 mb-0">
                        <i class="fas fa-check-circle me-2"></i>${this.files[0].name}
                    </div>`;
            } else {
                preview.innerHTML = `<i class="fas fa-cloud-upload-alt me-1"></i> Seret file atau klik untuk mengunggah`;
            }
        });
    </script>

</body>
</html>