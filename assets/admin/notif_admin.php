<?php
require '../../function.php';

// proteksi login & admin
if (!isset($_SESSION['log']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

// 1. Hitung Notifikasi (Hanya yang status_baca = 0)
$sm_unread = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM masuk WHERE deleted_at IS NULL AND status_baca = 0"));
$jumlah_notif = $sm_unread['total'];

// Data untuk list notifikasi (urutkan yang belum dibaca di paling atas)
$data = mysqli_query($conn, "SELECT * FROM masuk WHERE deleted_at IS NULL ORDER BY status_baca ASC, idmasuk DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi Admin - IASPRO</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="../../css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .sb-sidenav-dark { background-color: #212529; }
        .nav-link:hover { background-color: rgba(255,255,255,0.05); }

        .pulse { animation: pulse 1.5s infinite; }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(220,53,69,.6); }
            70% { box-shadow: 0 0 0 10px rgba(220,53,69,0); }
            100% { box-shadow: 0 0 0 0 rgba(220,53,69,0); }
        }

        .notif-card {
            border: none;
            border-left: 5px solid #dee2e6;
            border-radius: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            background: #fff;
            opacity: 0.7;
        }

        .unread {
            border-left: 5px solid #ffc107 !important;
            opacity: 1 !important;
            background: #fff;
        }

        .unread-dot {
            height: 10px;
            width: 10px;
            background-color: #dc3545;
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
        }

        .notif-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .detail { display: none; }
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
                    <a class="nav-link" href="index.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div> Dashboard
                    </a>

                    <div class="sb-sidenav-menu-heading">Manajemen Arsip</div>
                    <a class="nav-link" href="agendaadmin.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div> Agenda Surat
                    </a>
                    <a class="nav-link active d-flex justify-content-between align-items-center" href="notif_admin.php">
    <span>
        <div class="sb-nav-link-icon d-inline-block">
            <i class="fas fa-bell text-warning"></i> </div> 
        Notifikasi
    </span>
    <?php if($jumlah_notif > 0): ?>
        <span class="badge bg-danger rounded-pill pulse"><?= $jumlah_notif; ?></span>
    <?php endif; ?>
</a>

                    <div class="sb-sidenav-menu-heading">Sistem</div>
              
                    <a class="nav-link text-danger" href="../../logout.php">
                        <div class="sb-nav-link-icon text-danger"><i class="fas fa-power-off"></i></div> Logout
                    </a>
                </div>
            </div>
        </nav>
    </div>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                    <h1 class="fw-bold">Notifikasi</h1>
                    <span class="badge bg-secondary fs-6 px-3 py-2 rounded-pill">
                        <?= $jumlah_notif; ?> Pesan Belum Dibaca
                    </span>
                </div>
                <hr>

                <input type="text" id="searchInput" class="form-control mb-4 rounded-pill shadow-sm" style="max-width:350px;" placeholder="🔍 Cari nomor / asal surat...">

                <?php if (mysqli_num_rows($data) > 0) : ?>
                    <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                        <div class="card notif-card mb-3 <?= ($row['status_baca'] == 0) ? 'unread' : ''; ?>" 
                             onclick="handleNotifClick(this, '<?= $row['idmasuk']; ?>', <?= $row['status_baca']; ?>)">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="<?= ($row['status_baca'] == 0) ? 'text-warning' : 'text-muted'; ?> fw-bold mb-1">
                                        <?php if($row['status_baca'] == 0) echo '<span class="unread-dot pulse"></span>'; ?>
                                        <i class="fas fa-envelope-open-text me-1"></i> Surat Masuk Baru
                                    </h6>
                                    <small class="text-muted fw-bold"><?= date('d M Y', strtotime($row['tanggal_surat'])); ?></small>
                                </div>
                                <div class="mt-2" style="font-size: 0.9rem;">
                                    <div><b>Nomor:</b> <?= $row['nomor_surat']; ?></div>
                                    <div><b>Asal:</b> <?= $row['asal_surat']; ?></div>
                                </div>
                                <div class="detail mt-3 border-top pt-2" style="font-size: 0.9rem;">
                                    <div><b>Perihal:</b> <?= $row['perihal']; ?></div>
                                    <div><b>Status:</b> <span class="badge bg-light text-dark border"><?= $row['status']; ?></span></div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else : ?>
                    <div class="alert alert-light text-center p-5 shadow-sm">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i><br>
                        <h5 class="text-muted">Tidak ada notifikasi</h5>
                    </div>
                <?php endif; ?>

                <div class="mt-4 mb-5">
                    <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="fas fa-chevron-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    function handleNotifClick(card, id, statusBaca) {
        let detail = card.querySelector(".detail");
        detail.style.display = (detail.style.display === "block") ? "none" : "block";

        if (statusBaca === 0) {
            setTimeout(() => {
                window.location.href = 'bacatandai.php?id=' + id;
            }, 500);
        }
    }

    document.getElementById("searchInput").addEventListener("keyup", function () {
        let value = this.value.toLowerCase();
        document.querySelectorAll(".notif-card").forEach(card => {
            card.style.display = card.innerText.toLowerCase().includes(value) ? "" : "none";
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../js/scripts.js"></script>
</body>
</html>