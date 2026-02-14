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

// Ambil notifikasi surat belum dibaca
$query_notif = mysqli_query($conn, "SELECT COUNT(*) AS total FROM masuk WHERE deleted_at IS NULL AND status_baca=0");
$sm_unread = mysqli_fetch_assoc($query_notif);
$jumlah_notif = $sm_unread['total'] ?? 0;

/* =====================================
    LOGIKA PENCARIAN & FILTER DATA
   ===================================== */
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';

$subquery = "
    SELECT idmasuk AS id, nomor_surat, tanggal_surat, asal_surat AS asal, tujuan, perihal, status, keterangan, file_surat, 'Masuk' AS tipe 
    FROM masuk 
    WHERE deleted_at IS NULL
    UNION ALL
    SELECT idkeluar AS id, nomor_surat, tanggal_surat, '-' AS asal, tujuan, perihal, '' AS status, keterangan, file_surat, 'Keluar' AS tipe 
    FROM keluar
";

$sql = "SELECT * FROM ($subquery) a";
if ($keyword != '') {
    $sql .= " WHERE (nomor_surat LIKE '%$keyword%' OR perihal LIKE '%$keyword%' OR asal LIKE '%$keyword%' OR tujuan LIKE '%$keyword%')";
}
$sql .= " ORDER BY tanggal_surat DESC";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agenda Terpadu - IASPRO</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../../css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7fa; color: #2d3748; }
        .sb-sidenav-dark { background-color: #1a202c; }
        .nav-link:hover { background-color: rgba(255,255,255,0.05); }
        
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .agenda-row { cursor: pointer; transition: all 0.2s ease; }
        .agenda-row:hover { background-color: #f1f4ff !important; }
        
        .badge-masuk { background-color: #ebf4ff; color: #3182ce; border: 1px solid #bee3f8; }
        .badge-keluar { background-color: #f0fff4; color: #38a169; border: 1px solid #c6f6d5; }
        
        .preview-container { height: 75vh; width: 100%; border-radius: 8px; border: 1px solid #ddd; }
        #areaDownload { background: white; border-radius: 20px; border: 1px solid #eee; }
        
        .pulse { animation: pulse-red 2s infinite; }
        @keyframes pulse-red {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(229, 62, 62, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(229, 62, 62, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(229, 62, 62, 0); }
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
                            <div class="sb-nav-link-icon text-danger"><i class="fas fa-power-off"></i></div> Logout
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as: User</div>
                    IASPRO v2.0
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main class="container-fluid px-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h2 class="mt-4 fw-bold text-dark">Agenda Surat Terpadu</h2>
                        <p class="text-muted">Manajemen arsip surat masuk dan keluar secara tersentralisasi.</p>
                    </div>
                    <form action="" method="GET" class="my-2">
                        <div class="input-group">
                            <input class="form-control shadow-sm" type="text" name="keyword" placeholder="Cari data..." value="<?= htmlspecialchars($keyword) ?>" style="border-radius: 8px 0 0 8px;">
                            <button class="btn btn-primary shadow-sm" type="submit" style="border-radius: 0 8px 8px 0;"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
                
                <div class="card shadow-sm mb-4 overflow-hidden">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4 py-3">Tipe</th>
                                        <th>Nomor Surat</th>
                                        <th>Asal / Tujuan</th>
                                        <th>Perihal</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(mysqli_num_rows($query) > 0): ?>
                                        <?php while($r = mysqli_fetch_assoc($query)): ?>
                                        <tr class="agenda-row" 
                                            onclick="showDetail(this)"
                                            data-tipe="<?= $r['tipe'] ?>" 
                                            data-no="<?= htmlspecialchars($r['nomor_surat']) ?>"
                                            data-tgl="<?= date('d/m/Y', strtotime($r['tanggal_surat'])) ?>"
                                            data-asal="<?= htmlspecialchars($r['asal']) ?>" 
                                            data-tujuan="<?= htmlspecialchars($r['tujuan']) ?>"
                                            data-perihal="<?= htmlspecialchars($r['perihal']) ?>" 
                                            data-ket="<?= htmlspecialchars($r['keterangan'] ?: 'Tidak ada keterangan tambahan.') ?>"
                                            data-file="<?= htmlspecialchars($r['file_surat']) ?>">
                                            <td class="ps-4">
                                                <span class="badge rounded-pill <?= $r['tipe'] == 'Masuk' ? 'badge-masuk' : 'badge-keluar' ?> px-3 py-2">
                                                    <?= $r['tipe'] ?>
                                                </span>
                                            </td>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($r['nomor_surat']) ?></td>
                                            <td>
                                                <small class="text-muted d-block"><?= $r['tipe'] == 'Masuk' ? 'Diterima dari:' : 'Dikirim ke:' ?></small>
                                                <strong><?= $r['tipe'] == 'Masuk' ? $r['asal'] : $r['tujuan'] ?></strong>
                                            </td>
                                            <td><div class="text-truncate" style="max-width: 250px;"><?= htmlspecialchars($r['perihal']) ?></div></td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-primary rounded-pill px-3">Detail</button>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="5" class="text-center py-5 text-muted small">Data surat tidak ditemukan.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="detailAgenda" class="card mb-5 d-none border-top border-primary border-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h5 class="m-0 fw-bold text-primary"><i class="fas fa-info-circle me-2"></i>Rincian Arsip Digital</h5>
                        <button class="btn-close" onclick="tutupDetail()"></button>
                    </div>
                    <div class="card-body bg-light p-4">
                        <div id="areaDownload" class="mx-auto shadow p-4" style="max-width: 800px;">
                            <div class="row g-4">
                                <div class="col-md-6 border-bottom pb-2">
                                    <label class="text-muted small fw-bold">NOMOR SURAT</label>
                                    <h5 id="d_no" class="fw-bold text-dark mb-0"></h5>
                                </div>
                                <div class="col-md-6 text-md-end border-bottom pb-2">
                                    <label class="text-muted small fw-bold">TANGGAL PENERBITAN</label>
                                    <h6 id="d_tgl" class="text-dark mb-0"></h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small fw-bold">ASAL SURAT</label>
                                    <h6 id="d_asal" class="fw-bold mb-0"></h6>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <label class="text-muted small fw-bold">TUJUAN SURAT</label>
                                    <h6 id="d_tujuan" class="fw-bold text-info mb-0"></h6>
                                </div>
                                <div class="col-12 mt-3">
                                    <label class="text-muted small fw-bold">PERIHAL / SUBJEK</label>
                                    <p id="d_perihal" class="fw-bold text-primary fs-5 mb-0"></p>
                                </div>
                                <div class="col-12 bg-white p-3 rounded border">
                                    <label class="text-muted small fw-bold mb-2">CATATAN & KETERANGAN</label>
                                    <p id="d_ket" class="text-secondary mb-0" style="line-height: 1.6;"></p>
                                </div>
                                <div class="col-12 text-center mt-4">
                                    <div id="fileInfoArea"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-4 pt-3">
                            <button class="btn btn-secondary me-2 px-4 rounded-pill" onclick="tutupDetail()">Tutup</button>
                            <button class="btn btn-danger px-4 rounded-pill" onclick="downloadPDF()"><i class="fas fa-file-pdf me-2"></i>Ekspor PDF</button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../js/scripts.js"></script>
    <script>
        // ... (JS showDetail, downloadPDF, dll tetap sama)
        const detailPanel = document.getElementById('detailAgenda');
        function showDetail(row) {
            detailPanel.classList.remove('d-none');
            document.getElementById('d_no').innerText = row.dataset.no;
            document.getElementById('d_tgl').innerText = row.dataset.tgl;
            document.getElementById('d_asal').innerText = row.dataset.asal;
            document.getElementById('d_tujuan').innerText = row.dataset.tujuan;
            document.getElementById('d_perihal').innerText = row.dataset.perihal;
            document.getElementById('d_ket').innerText = row.dataset.ket;
            const file = row.dataset.file;
            const tipe = row.dataset.tipe.toLowerCase();
            const fileArea = document.getElementById('fileInfoArea');
            if(file && file !== "") {
                const path = (tipe === 'masuk') ? "../../file_surat/" + file : "../../file_keluar/" + file;
                fileArea.innerHTML = `<button class="btn btn-primary rounded-pill px-4" onclick="window.open('${path}')"><i class="fas fa-eye me-2"></i>Buka Berkas Digital</button>`;
            } else {
                fileArea.innerHTML = `<div class="alert alert-warning py-2 small">Berkas tidak tersedia.</div>`;
            }
            detailPanel.scrollIntoView({ behavior: 'smooth' });
        }
        function tutupDetail() { detailPanel.classList.add('d-none'); }
        function downloadPDF() {
            const { jsPDF } = window.jspdf;
            html2canvas(document.getElementById('areaDownload')).then(canvas => {
                const pdf = new jsPDF('p', 'mm', 'a4');
                pdf.addImage(canvas.toDataURL('image/png'), 'PNG', 10, 10, 190, 0);
                pdf.save(`Arsip_${document.getElementById('d_no').innerText}.pdf`);
            });
        }
    </script>
</body>
</html>