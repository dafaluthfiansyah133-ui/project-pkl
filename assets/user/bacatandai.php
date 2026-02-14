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
   LOGIKA HAPUS DATA
===================== */
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $idHapus = mysqli_real_escape_string($conn, $_GET['id']);
    $q = mysqli_query($conn, "UPDATE masuk SET deleted_at = NOW() WHERE idmasuk = '$idHapus'");
    if ($q) {
        echo "<script>alert('Data Berhasil Dihapus!'); window.location.href='agendaadmin.php';</script>";
    }
}

/* =====================
   QUERY DATA
===================== */
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';
$sql = "SELECT * FROM masuk WHERE deleted_at IS NULL";
if ($keyword != '') {
    $sql .= " AND (nomor_surat LIKE '%$keyword%' OR asal_surat LIKE '%$keyword%' OR perihal LIKE '%$keyword%')";
}
$sql .= " ORDER BY idmasuk DESC";
$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agenda Surat Masuk - IASPRO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../../css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; }
        .sb-topnav { z-index: 1039; }
        .card { border: none; border-radius: 12px; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
        .table thead th { background-color: #f8f9fc; color: #4e73df; font-weight: 700; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; border-bottom: 2px solid #e3e6f0; }
        .agenda-row:hover { background-color: #f1f4ff !important; cursor: pointer; }
        .btn-action { width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; transition: 0.2s; }
        .badge-status { font-size: 0.7rem; padding: 0.5em 1em; }
        .text-truncate-custom { max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        
        /* Smooth Scroll Setup */
        html { scroll-behavior: smooth; }
        
        /* Print Utility */
        @media print {
            .sb-topnav, #layoutSidenav_nav, .d-flex.justify-content-between, .card.mb-4, .mt-4.d-flex {
                display: none !important;
            }
            #boxDetail { display: block !important; border: none !important; box-shadow: none !important; }
        }
    </style>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3 fw-bold" href="index.php">IASPRO <span class="text-info">ADMIN</span></a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4" id="sidebarToggle"><i class="fas fa-bars"></i></button>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Main</div>
                        <a class="nav-link" href="index.php"><div class="sb-nav-link-icon text-info"><i class="fas fa-tachometer-alt"></i></div> Dashboard</a>
                        <div class="sb-sidenav-menu-heading">Arsip</div>
                        <a class="nav-link active" href="agendaadmin.php"><div class="sb-nav-link-icon"><i class="fas fa-book"></i></div> Agenda Surat</a>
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
                <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                    <div>
                        <h3 class="fw-bold text-dark mb-0">Agenda Surat Masuk</h3>
                        <p class="text-muted small mb-0">Klik pada baris surat untuk melihat detail lengkap.</p>
                    </div>
                    <form action="" method="GET" class="d-flex" style="width: 300px;">
                        <div class="input-group">
                            <input class="form-control border-0 shadow-sm" type="search" name="keyword" placeholder="Cari surat..." value="<?= htmlspecialchars($keyword) ?>">
                            <button class="btn btn-primary shadow-sm" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>

                <div class="card mb-4" id="tabelUtama">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="min-width: 1000px;">
                                <thead>
                                    <tr>
                                        <th class="ps-4">No. Surat</th>
                                        <th>Tanggal</th>
                                        <th>Asal Instansi</th>
                                        <th>Perihal</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                                    <tr class="agenda-row" onclick="bukaDetail('<?= $row['nomor_surat'] ?>', '<?= date('d M Y', strtotime($row['tanggal_surat'])) ?>', '<?= $row['asal_surat'] ?>', '<?= $row['tujuan'] ?>', '<?= addslashes($row['perihal']) ?>', '<?= $row['status'] ?>', '<?= addslashes($row['keterangan']) ?>', '<?= $row['file_surat'] ?>')">
                                        <td class="ps-4 fw-600 text-primary"><?= $row['nomor_surat'] ?></td>
                                        <td class="small text-muted"><?= date('d/m/Y', strtotime($row['tanggal_surat'])) ?></td>
                                        <td class="fw-500"><?= $row['asal_surat'] ?></td>
                                        <td><div class="text-truncate-custom"><?= $row['perihal'] ?></div></td>
                                        <td class="text-center">
                                            <span class="badge badge-status rounded-pill <?= ($row['status_baca'] == 1) ? 'bg-success' : 'bg-warning text-dark' ?>">
                                                <?= $row['status'] ?>
                                            </span>
                                        </td>
                                        <td class="text-center pe-4">
                                            <div class="d-flex justify-content-center gap-2">
                                                <?php if(!empty($row['file_surat'])): ?>
                                                    <a href="../../file_surat/<?= $row['file_surat'] ?>" target="_blank" class="btn-action btn btn-outline-primary shadow-sm" title="Buka PDF" onclick="event.stopPropagation();">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <a href="agendaadmin.php?hapus=true&id=<?= $row['idmasuk'] ?>" class="btn-action btn btn-outline-danger shadow-sm" title="Hapus" onclick="event.stopPropagation(); return confirm('Hapus data ini?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="boxDetail" class="card d-none mb-5 border-start border-primary border-5 shadow-lg">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-info-circle me-2"></i>Informasi Detail Surat</h5>
                        <button class="btn-close" onclick="tutupDetail()"></button>
                    </div>
                    <div class="card-body">
                        <div class="row g-4" id="areaCetak">
                            <div class="col-md-4">
                                <small class="text-muted d-block">Nomor Surat</small>
                                <p id="d_no" class="fw-bold fs-5 mb-0 text-dark"></p>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Asal Instansi</small>
                                <p id="d_asal" class="fw-bold mb-0"></p>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Tanggal Surat</small>
                                <p id="d_tgl" class="mb-0"></p>
                            </div>
                            <div class="col-12 bg-light p-3 rounded-3 border">
                                <small class="text-muted d-block text-primary fw-bold">Perihal</small>
                                <p id="d_perihal" class="fw-bold mb-2"></p>
                                <hr class="my-2">
                                <small class="text-muted d-block">Keterangan Tambahan</small>
                                <p id="d_ket" class="small mb-0 text-secondary"></p>
                            </div>
                        </div>
                        
                        <div class="mt-4 d-flex justify-content-between align-items-center border-top pt-3">
                            <div class="d-flex gap-2">
                                <button class="btn btn-secondary btn-sm px-4 shadow-sm" onclick="tutupDetail()">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
                                </button>
                                <div id="d_file_btn"></div>
                            </div>
                            <button class="btn btn-dark btn-sm px-4 shadow-sm" onclick="cetakHalaman()">
                                <i class="fas fa-print me-2"></i>Cetak Ringkasan
                            </button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../js/scripts.js"></script>
    <script>
        function bukaDetail(no, tgl, asal, tujuan, perihal, status, ket, file) {
            // Tampilkan box detail
            const box = document.getElementById('boxDetail');
            box.classList.remove('d-none');
            
            // Masukkan data ke elemen ID
            document.getElementById('d_no').innerText = no;
            document.getElementById('d_tgl').innerText = tgl;
            document.getElementById('d_asal').innerText = asal;
            document.getElementById('d_perihal').innerText = perihal;
            document.getElementById('d_ket').innerText = ket || 'Tidak ada keterangan tambahan.';
            
            // Logika Tombol File
            const btnFile = document.getElementById('d_file_btn');
            if(file && file !== "") {
                btnFile.innerHTML = `<a href="../../file_surat/${file}" target="_blank" class="btn btn-primary btn-sm px-4 shadow-sm"><i class="fas fa-file-pdf me-2"></i>Buka Lampiran</a>`;
            } else {
                btnFile.innerHTML = `<button class="btn btn-light btn-sm px-4 disabled">Tanpa Lampiran</button>`;
            }
            
            // Scroll halus ke arah Box Detail
            box.scrollIntoView({ behavior: 'smooth' });
        }

        function tutupDetail() {
            // Sembunyikan box detail
            document.getElementById('boxDetail').classList.add('d-none');
            // Balikkan scroll ke atas tabel secara halus
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function cetakHalaman() {
            window.print();
        }
    </script>
</body>
</html>