<?php
require '../../function.php';

/* =====================================
    PROTEKSI LOGIN & ROLE USER
   ===================================== */
if (!isset($_SESSION['log'])) {
    header("Location: ../../login.php");
    exit;
}

if ($_SESSION['role'] !== 'user') {
    header("Location: ../admin/index.php");
    exit;
}

// 1. Hitung Notifikasi (Hanya yang status_baca = 0)
$sm_unread = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM masuk WHERE deleted_at IS NULL AND status_baca = 0"));
$jumlah_notif = $sm_unread['total'] ?? 0;

// 2. Ambil data notifikasi (Urutkan yang belum dibaca di atas)
$data = mysqli_query($conn, "SELECT * FROM masuk WHERE deleted_at IS NULL ORDER BY status_baca ASC, idmasuk DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pusat Notifikasi - IASPRO</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../../css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7fa; color: #2d3748; }
        .sb-sidenav-dark { background-color: #1a202c; }
        
        /* Navbar & Sidebar Consistency */
        .sb-topnav.navbar-dark.bg-dark { background-color: #1a202c !important; }
        .nav-link:hover { background-color: rgba(255,255,255,0.05); }

        /* Notification Badge Pulse */
        .pulse { animation: pulse-red 2s infinite; }
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(229, 62, 62, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(229, 62, 62, 0); }
            100% { box-shadow: 0 0 0 0 rgba(229, 62, 62, 0); }
        }

        /* Notification Card Styles */
        .notif-card {
            border: none;
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            background: #fff;
            position: relative;
            overflow: hidden;
            border: 1px solid #edf2f7;
        }

        .notif-card.unread {
            background: #ffffff;
            border-left: 5px solid #3182ce; /* Biru untuk User */
            box-shadow: 0 10px 20px rgba(49, 130, 206, 0.08);
        }

        .notif-card:not(.unread) {
            opacity: 0.8;
            border-left: 5px solid #cbd5e0;
        }

        .unread-dot {
            height: 8px;
            width: 8px;
            background-color: #3182ce;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }

        .notif-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.07);
        }

        .search-bar { 
            border-radius: 12px; 
            border: 1px solid #e2e8f0; 
            padding-left: 45px !important; 
            transition: 0.3s;
            height: 48px;
        }
        .search-bar:focus { box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.1); border-color: #3182ce; outline: none; }
        
        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            color: #a0aec0;
        }

        .detail { display: none; }
        
        .status-badge {
            font-size: 0.75rem;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 600;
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
                    <a class="nav-link" href="index.php">
                        <div class="sb-nav-link-icon text-info"><i class="fas fa-columns"></i></div> Dashboard
                    </a>

                    <div class="sb-sidenav-menu-heading">Manajemen Arsip</div>
                    <a class="nav-link" href="agendanew.php">
                        <div class="sb-nav-link-icon text-info"><i class="fas fa-folder-open"></i></div> Agenda Terpadu
                    </a>
                    
                    <a class="nav-link active d-flex justify-content-between align-items-center" href="notif_user.php">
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
                <div class="small">Logged in as:</div>
                Atasan (User)
            </div>
        </nav>
    </div>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-4 mb-3">
                    <div>
                        <h2 class="fw-bold text-dark mb-1">Pusat Notifikasi</h2>
                        <p class="text-muted">Pantau surat masuk terbaru yang memerlukan perhatian Anda.</p>
                    </div>
                    <div class="bg-white border px-4 py-2 rounded-pill shadow-sm">
                        <i class="fas fa-envelope text-primary me-2"></i>
                        <span class="fw-bold text-dark"><?= $jumlah_notif; ?></span> 
                        <span class="text-muted small"> Belum Dibaca</span>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-5 position-relative">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="searchInput" class="form-control search-bar shadow-sm" placeholder="Cari nomor surat atau pengirim...">
                    </div>
                </div>

                <div id="notifContainer">
                    <?php if (mysqli_num_rows($data) > 0) : ?>
                        <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                            <div class="card notif-card mb-3 <?= ($row['status_baca'] == 0) ? 'unread' : ''; ?>" 
                                 onclick="handleNotifClick(this, '<?= $row['idmasuk']; ?>', <?= $row['status_baca']; ?>)">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center">
                                            <?php if($row['status_baca'] == 0): ?>
                                                <span class="unread-dot pulse"></span>
                                            <?php endif; ?>
                                            <h6 class="fw-bold mb-0 <?= ($row['status_baca'] == 0) ? 'text-primary' : 'text-dark'; ?>">
                                                <i class="fas fa-file-alt me-2 opacity-50"></i>
                                                Pemberitahuan Surat Masuk
                                            </h6>
                                        </div>
                                        <span class="text-muted" style="font-size: 0.85rem;">
                                            <i class="far fa-clock me-1"></i> <?= date('d M Y', strtotime($row['tanggal_surat'])); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-4">
                                            <label class="text-muted small fw-bold d-block text-uppercase" style="letter-spacing: 0.5px;">Nomor Surat</label>
                                            <span class="text-dark fw-semibold"><?= $row['nomor_surat']; ?></span>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="text-muted small fw-bold d-block text-uppercase" style="letter-spacing: 0.5px;">Asal Instansi</label>
                                            <span class="text-dark fw-semibold"><?= $row['asal_surat']; ?></span>
                                        </div>
                                    </div>

                                    <div class="detail mt-4 pt-3 border-top">
                                        <div class="mb-3">
                                            <label class="text-muted small fw-bold d-block text-uppercase mb-1">Perihal / Isi Ringkas</label>
                                            <p class="mb-0 text-dark bg-light p-3 rounded-3" style="line-height: 1.6; border: 1px dashed #cbd5e0;">
                                                <?= $row['perihal']; ?>
                                            </p>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="status-badge bg-light text-primary border">
                                                    <i class="fas fa-tag me-1"></i> Arsip: <?= $row['status']; ?>
                                                </span>
                                            </div>
                                            <?php if($row['status_baca'] == 0): ?>
                                                <div class="text-primary small fw-bold italic">
                                                    <i class="fas fa-spinner fa-spin me-2"></i> Memproses tanda baca...
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted small"><i class="fas fa-check-double me-1 text-success"></i> Terbaca</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <div class="text-center py-5 bg-white rounded-4 border border-dashed">
                            <i class="fas fa-inbox fa-3x text-muted opacity-25 mb-3"></i>
                            <h5 class="text-muted fw-bold">Tidak ada notifikasi</h5>
                            <p class="text-muted small">Semua surat masuk telah Anda tinjau.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-5 mb-5 text-center">
                    <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill px-4 fw-bold shadow-sm">
                        <i class="fas fa-chevron-left me-2"></i>Dashboard
                    </a>
                </div>
            </div>
        </main>
        <footer class="py-4 bg-white mt-auto border-top text-center small text-muted">
            <strong>IASPRO System</strong> &copy; <?= date('Y'); ?> | Management of Professional Archive
        </footer>
    </div>
</div>

<script>
    function handleNotifClick(card, id, statusBaca) {
        let detail = card.querySelector(".detail");
        
        if (detail.style.display === "block") {
            detail.style.display = "none";
            card.style.transform = "translateY(0)";
        } else {
            // Tutup detail lain agar rapi
            document.querySelectorAll(".detail").forEach(d => d.style.display = "none");
            detail.style.display = "block";
            
            if (statusBaca === 0) {
                setTimeout(() => {
                    window.location.href = 'bacatandai.php?id=' + id;
                }, 1500);
            }
        }
    }

    // Fungsi Pencarian Real-time
    document.getElementById("searchInput").addEventListener("keyup", function () {
        let value = this.value.toLowerCase();
        document.querySelectorAll(".notif-card").forEach(card => {
            let text = card.innerText.toLowerCase();
            card.style.display = text.includes(value) ? "" : "none";
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../js/scripts.js"></script>
</body>
</html>