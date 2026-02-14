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
   AMBIL DATA STATISTIK
===================== */
$count_masuk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM masuk WHERE deleted_at IS NULL"))['total'];
$count_keluar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM keluar"))['total'];
$count_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM login"))['total'];

// LOGIKA TAMBAHAN: HITUNG PERSENTASE UNTUK PROGRESS BAR
$total_surat = $count_masuk + $count_keluar;
$persen_masuk = $total_surat > 0 ? ($count_masuk / $total_surat) * 100 : 0;
$persen_keluar = $total_surat > 0 ? ($count_keluar / $total_surat) * 100 : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - IASPRO</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="../../css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fc; }
        .page-title { font-weight:700; color: #2c3e50; }
        
        /* Stat Card Modern */
        .stat-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s;
            overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .icon-box {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Quick Action Cards */
        .action-card {
            background: #fff;
            border: 1px solid #e3e6f0;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            display: block;
            height: 100%;
        }
        .action-card:hover {
            border-color: #4e73df;
            background: #f8f9ff;
            box-shadow: 0 10px 20px rgba(78,115,223,0.1);
        }
        .action-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
            display: inline-block;
        }
        .action-title {
            font-weight: 700;
            color: #4e73df;
            margin-bottom: 0.5rem;
        }
        .action-desc {
            font-size: 0.8rem;
            color: #858796;
        }

        .welcome-banner {
            background: linear-gradient(45deg, #4e73df, #224abe);
            border-radius: 20px;
            padding: 2rem;
            color: white;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        /* FITUR BARU: Digital Clock Styling */
        .digital-clock {
            font-weight: 600;
            background: rgba(0,0,0,0.1);
            padding: 10px 20px;
            border-radius: 50px;
            display: inline-block;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.2);
        }
    </style>
</head>

<body class="sb-nav-fixed">

<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark shadow-sm">
    <a class="navbar-brand ps-3 fw-bold" href="index.php">IASPRO <span class="text-info">ADMIN</span></a>
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4" id="sidebarToggle"><i class="fas fa-bars"></i></button>
</nav>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Main</div>
                    <a class="nav-link active" href="index.php"><div class="sb-nav-link-icon text-info"><i class="fas fa-tachometer-alt"></i></div> Dashboard</a>
                    <div class="sb-sidenav-menu-heading">Arsip</div>
                    <a class="nav-link" href="agendaadmin.php"><div class="sb-nav-link-icon"><i class="fas fa-book"></i></div> Agenda Surat</a>
                    <a class="nav-link" href="masukadmin.php"><div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div> Surat Masuk</a>
                    <a class="nav-link" href="keluaradmin.php"><div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div> Surat Keluar</a>
                    <hr class="mx-3 opacity-25">
                    <a class="nav-link text-danger" href="../../logout.php"><div class="sb-nav-link-icon text-danger"><i class="fas fa-power-off"></i></div> Logout</a>
                </div>
            </div>
        </nav>
    </div>

    <div id="layoutSidenav_content">
        <main class="container-fluid px-4">
            
            <div class="welcome-banner mt-4">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h2 class="fw-bold">Selamat Datang, Administrator!</h2>
                        <p class="mb-3">Pantau aktivitas surat menyurat dan kelola arsip IASPRO dengan lebih efisien hari ini.</p>
                        <div class="digital-clock">
                            <i class="far fa-clock me-2"></i><span id="clock">00:00:00</span>
                            <span class="mx-2">|</span>
                            <i class="far fa-calendar-alt me-2"></i><span><?= date('d M Y'); ?></span>
                        </div>
                    </div>
                </div>
                <i class="fas fa-shield-alt fa-10x" style="position: absolute; right: -20px; top: -20px; opacity: 0.1;"></i>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="stat-card bg-primary text-white p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small opacity-75">Total Surat Masuk</div>
                            <h3 class="fw-bold mb-0"><?= $count_masuk ?></h3>
                        </div>
                        <div class="icon-box"><i class="fas fa-envelope"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card bg-success text-white p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small opacity-75">Total Surat Keluar</div>
                            <h3 class="fw-bold mb-0"><?= $count_keluar ?></h3>
                        </div>
                        <div class="icon-box"><i class="fas fa-paper-plane"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card bg-info text-white p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small opacity-75">Pengguna Aktif</div>
                            <h3 class="fw-bold mb-0"><?= $count_user ?></h3>
                        </div>
                        <div class="icon-box"><i class="fas fa-users"></i></div>
                    </div>
                </div>
            </div>

            <div class="row mb-4 g-4">
                <div class="col-lg-8">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fas fa-bolt text-warning me-2"></i>Aksi Cepat</h5>
                    <div class="row g-3">
                        <div class="col-md-6 col-xl-3">
                            <a href="masukadmin.php" class="action-card shadow-sm">
                                <div class="action-icon text-primary"><i class="fas fa-file-import"></i></div>
                                <div class="action-title">Input Masuk</div>
                                <p class="action-desc mb-0">Tambah arsip surat masuk baru.</p>
                            </a>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <a href="keluaradmin.php" class="action-card shadow-sm">
                                <div class="action-icon text-success"><i class="fas fa-file-export"></i></div>
                                <div class="action-title">Input Keluar</div>
                                <p class="action-desc mb-0">Buat catatan surat keluar baru.</p>
                            </a>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <a href="agendaadmin.php" class="action-card shadow-sm">
                                <div class="action-icon text-indigo" style="color: #6610f2;"><i class="fas fa-print"></i></div>
                                <div class="action-title">Cetak Laporan</div>
                                <p class="action-desc mb-0">Ekspor agenda ke PDF/Gambar.</p>
                            </a>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <a href="notif_admin.php" class="action-card shadow-sm">
                                <div class="action-icon text-warning"><i class="fas fa-bell"></i></div>
                                <div class="action-title">Pusat Notif</div>
                                <p class="action-desc mb-0">Cek surat yang belum divalidasi.</p>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fas fa-chart-pie text-info me-2"></i>Ringkasan Data</h5>
                    <div class="card shadow border-0 p-4" style="border-radius: 15px; height: calc(100% - 38px);">
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-1 small">
                                <span>Surat Masuk</span>
                                <span class="fw-bold"><?= round($persen_masuk) ?>%</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $persen_masuk ?>%"></div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-1 small">
                                <span>Surat Keluar</span>
                                <span class="fw-bold"><?= round($persen_keluar) ?>%</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: <?= $persen_keluar ?>%"></div>
                            </div>
                        </div>
                        <div class="mt-auto p-3 bg-light rounded-3">
                            <small class="text-muted d-block text-center italic">"Manajemen arsip yang baik adalah kunci tertib administrasi."</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow border-0 mb-5" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="m-0 fw-bold text-primary">Status Koneksi & Keamanan</h6>
                </div>
                <div class="card-body border-top">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <span class="p-3 bg-light rounded-circle d-inline-block">
                                <i class="fas fa-server text-success"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="small fw-bold">Database Server: Connected</div>
                            <div class="small text-muted">Sistem berjalan dengan optimal. Data dicadangkan otomatis.</div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
        <footer class="py-4 bg-white mt-auto border-top text-center small text-muted">
            IASPRO &copy; <?= date('Y'); ?> | Professional Archiving System
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../js/scripts.js"></script>

<script>
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
    }
    setInterval(updateClock, 1000);
    updateClock(); // Jalankan sekali saat load
</script>

</body>
</html>