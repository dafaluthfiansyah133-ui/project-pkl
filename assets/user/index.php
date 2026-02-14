<?php
require '../../function.php';

// proteksi login
if (!isset($_SESSION['log'])) {
    header("Location: ../../login.php");
    exit;
}

// proteksi role
if ($_SESSION['role'] !== 'user') {
    header("Location: ../admin/index.php");
    exit;
}

// 1. Hitung Notifikasi Global
$query_notif = mysqli_query($conn, "SELECT COUNT(*) AS total FROM masuk WHERE deleted_at IS NULL AND status_baca=0");
$sm_unread = mysqli_fetch_assoc($query_notif);
$jumlah_notif = $sm_unread['total'] ?? 0;

// 2. Ambil data statistik
$query_sm_total = mysqli_query($conn, "SELECT COUNT(*) AS total FROM masuk WHERE deleted_at IS NULL");
$res_sm = mysqli_fetch_assoc($query_sm_total);
$total_sm = $res_sm['total'] ?? 0;

$query_sk = mysqli_query($conn, "SELECT COUNT(*) AS total FROM keluar");
$res_sk = mysqli_fetch_assoc($query_sk);
$total_sk = $res_sk['total'] ?? 0;

$query_su = mysqli_query($conn, "SELECT COUNT(*) AS total FROM login");
$res_su = mysqli_fetch_assoc($query_su);
$total_su = $res_su['total'] ?? 0;

$data_terbaru = mysqli_query($conn, "SELECT * FROM masuk WHERE deleted_at IS NULL ORDER BY idmasuk DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - IASPRO</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../../css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7fa; color: #2d3748; }
        .sb-sidenav-dark { background-color: #1a202c; }
        
        .welcome-banner { 
            background: linear-gradient(to right, #ffffff, #edf2f7); 
            border-radius: 20px; 
            padding: 30px; 
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }

        .card-stats { 
            border: none; 
            border-radius: 20px; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        }
        .card-stats:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
        
        .stat-icon-box {
            width: 60px; height: 60px; border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; margin-bottom: 20px;
        }

        .bg-soft-primary { background-color: #ebf4ff; color: #3182ce; }
        .bg-soft-danger { background-color: #fff5f5; color: #e53e3e; }
        .bg-soft-success { background-color: #f0fff4; color: #38a169; }

        .stat-value { font-size: 2.2rem; font-weight: 800; color: #1a202c; margin-bottom: 5px; }
        .stat-label { color: #718096; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .table-custom { background: white; border-radius: 20px; overflow: hidden; border: none; }
        .table-custom th { border: none; padding: 1.2rem; color: #4a5568; font-size: 0.8rem; text-transform: uppercase; }
        .table-custom td { padding: 1.2rem; border-color: #edf2f7; vertical-align: middle; }

        .pulse { animation: pulse-red 2s infinite; }
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(229, 62, 62, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(229, 62, 62, 0); }
            100% { box-shadow: 0 0 0 0 rgba(229, 62, 62, 0); }
        }
    </style>
</head>

<body class="sb-nav-fixed">

<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark shadow-sm">
    <a class="navbar-brand ps-3 fw-bold" href="index.php">IASPRO <span class="text-info">USER</span></a>
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4" id="sidebarToggle"><i class="fas fa-bars"></i></button>
</nav>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark shadow">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Main</div>
                    <a class="nav-link active" href="index.php">
                        <div class="sb-nav-link-icon text-info"><i class="fas fa-columns"></i></div> Dashboard
                    </a>
                    
                    <div class="sb-sidenav-menu-heading">Manajemen Arsip</div>
                    <a class="nav-link" href="agendanew.php">
                        <div class="sb-nav-link-icon text-info"><i class="fas fa-folder-open"></i></div> Agenda Terpadu
                    </a>
                    
                    <a class="nav-link d-flex justify-content-between align-items-center" href="notif_user.php">
                        <span>
                            <div class="sb-nav-link-icon d-inline-block">
                                <i class="fas fa-bell text-warning"></i>
                            </div> Notifikasi
                        </span>
                        <?php if($jumlah_notif > 0): ?>
                            <span class="badge bg-danger rounded-pill pulse"><?= $jumlah_notif; ?></span>
                        <?php endif; ?>
                    </a>

                    <hr class="mx-3 opacity-25">
                    <a class="nav-link text-danger" href="../../logout.php">
                        <div class="sb-nav-link-icon text-danger"><i class="fas fa-sign-out-alt"></i></div> Logout
                    </a>
                </div>
            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Level Akses:</div>
                User
            </div>
        </nav>
    </div>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <div class="welcome-banner mt-4">
                    <h2 class="fw-bold mb-1">Selamat Datang, User</h2>
                    <p class="text-muted mb-0">Berikut adalah ringkasan performa dokumen kantor Anda hari ini.</p>
                </div>

                <div class="row">
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card card-stats shadow-sm h-100 bg-white">
                            <div class="card-body p-4">
                                <div class="stat-icon-box bg-soft-primary"><i class="fas fa-download"></i></div>
                                <div class="stat-label">Surat Masuk</div>
                                <div class="stat-value"><?= number_format($total_sm); ?></div>
                                <div class="text-success small fw-bold"><i class="fas fa-check-circle me-1"></i>Arsip Aktif</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card card-stats shadow-sm h-100 bg-white">
                            <div class="card-body p-4">
                                <div class="stat-icon-box bg-soft-danger"><i class="fas fa-upload"></i></div>
                                <div class="stat-label">Surat Keluar</div>
                                <div class="stat-value"><?= number_format($total_sk); ?></div>
                                <div class="text-muted small fw-bold"><i class="fas fa-history me-1"></i>Total Keluar</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-12 mb-4">
                        <div class="card card-stats shadow-sm h-100 bg-white">
                            <div class="card-body p-4">
                                <div class="stat-icon-box bg-soft-success"><i class="fas fa-user-shield"></i></div>
                                <div class="stat-label">Akses Sistem</div>
                                <div class="stat-value"><?= number_format($total_su); ?></div>
                                <div class="text-muted small fw-bold"><i class="fas fa-lock me-1"></i>User Terdaftar</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card table-custom shadow-sm mb-5">
                    <div class="card-header bg-white py-4 px-4 d-flex justify-content-between align-items-center border-0">
                        <h5 class="fw-bold m-0">Dokumen Masuk Terbaru</h5>
                        <a href="agendanew.php" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Agenda Lengkap</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">No. Surat</th>
                                        <th>Pengirim</th>
                                        <th>Perihal Dokumen</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(mysqli_num_rows($data_terbaru) > 0): ?>
                                        <?php while($row = mysqli_fetch_assoc($data_terbaru)): ?>
                                        <tr>
                                            <td class="ps-4 fw-bold text-primary"><?= $row['nomor_surat']; ?></td>
                                            <td><?= $row['asal_surat']; ?></td>
                                            <td><div class="text-truncate" style="max-width: 250px;"><?= $row['perihal']; ?></div></td>
                                            <td class="text-center">
                                                <a href="agendanew.php" class="btn btn-light btn-sm border">Detail</a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" class="text-center py-5">Tidak ada aktivitas.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        
        <footer class="py-4 bg-white mt-auto border-top text-center small text-muted">
            <strong>IASPRO Digital Archive</strong> | Sistem Manajemen Arsip Profesional
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../js/scripts.js"></script>
</body>
</html>