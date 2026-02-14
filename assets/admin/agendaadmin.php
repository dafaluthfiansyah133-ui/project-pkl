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
    $sql .= " AND (nomor_surat LIKE '%$keyword%' OR asal_surat LIKE '%$keyword%' OR perihal LIKE '%$keyword%' OR tujuan LIKE '%$keyword%')";
}
$sql .= " ORDER BY idmasuk DESC";
$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agenda Admin - IASPRO</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../../css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fc; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .agenda-row { cursor: pointer; transition: all 0.2s ease; }
        .agenda-row:hover { background-color: #f1f4ff !important; transform: scale(1.002); }
        .table thead th { background-color: #f8f9fc; color: #858796; text-transform: uppercase; font-size: 0.75rem; border: none; padding: 15px; }
        .preview-container { height: 85vh; width: 100%; border: none; background-color: #525659; }
        #areaDownload { background: white; border-radius: 10px; border: 1px solid #eee; }
        .btn-round { border-radius: 50px; padding: 5px 20px; }
    </style>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark shadow-sm">
        <a class="navbar-brand ps-3 fw-bold" href="index.php">IASPRO <span class="text-info">ADMIN</span></a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4" id="sidebarToggle"><i class="fas fa-bars"></i></button>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark shadow">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Utama</div>
                        <a class="nav-link" href="index.php"><div class="sb-nav-link-icon text-info"><i class="fas fa-tachometer-alt"></i></div> Dashboard</a>
                        <div class="sb-sidenav-menu-heading">Manajemen Arsip</div>
                        <a class="nav-link active" href="agendaadmin.php"><div class="sb-nav-link-icon text-primary"><i class="fas fa-book"></i></div> Agenda Surat</a>
                        <a class="nav-link" href="masukadmin.php"><div class="sb-nav-link-icon"><i class="fas fa-envelope-open-text"></i></div> Surat Masuk</a>
                        <a class="nav-link" href="keluaradmin.php"><div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div> Surat Keluar</a>
                        <hr class="mx-3 opacity-25">
                        <a class="nav-link text-danger" href="../../logout.php"><div class="sb-nav-link-icon text-danger"><i class="fas fa-sign-out-alt"></i></div> Logout</a>
                    </div>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main class="container-fluid px-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-4 mb-4">
                    <div>
                        <h2 class="fw-bold text-dark mb-0">Agenda Surat Masuk</h2>
                        <p class="text-muted small">Kelola data arsip (Admin Mode)</p>
                    </div>
                    <form action="" method="GET" class="my-2">
                        <div class="input-group shadow-sm">
                            <input class="form-control border-0" type="search" name="keyword" placeholder="Cari..." value="<?= htmlspecialchars($keyword) ?>" style="border-radius: 8px 0 0 8px;">
                            <button class="btn btn-primary" type="submit" style="border-radius: 0 8px 8px 0;"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>

                <div class="card shadow-sm mb-4 overflow-hidden">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">No. Surat</th>
                                        <th>Tanggal</th>
                                        <th>Asal</th>
                                        <th>Tujuan</th>
                                        <th>Perihal</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                                    <tr class="agenda-row" 
                                        onclick="showDetail(this)"
                                        data-no="<?= htmlspecialchars($row['nomor_surat']) ?>"
                                        data-tgl="<?= date('d/m/Y', strtotime($row['tanggal_surat'])) ?>"
                                        data-asal="<?= htmlspecialchars($row['asal_surat']) ?>"
                                        data-tujuan="<?= htmlspecialchars($row['tujuan']) ?>"
                                        data-perihal="<?= htmlspecialchars($row['perihal']) ?>"
                                        data-status="<?= htmlspecialchars($row['status']) ?>"
                                        data-ket="<?= htmlspecialchars($row['keterangan'] ?: 'Tidak ada keterangan.') ?>"
                                        data-file="<?= htmlspecialchars($row['file_surat']) ?>">
                                        
                                        <td class="ps-4 fw-bold text-primary"><?= $row['nomor_surat'] ?></td>
                                        <td><?= date('d/m/Y', strtotime($row['tanggal_surat'])) ?></td>
                                        <td><?= $row['asal_surat'] ?></td>
                                        <td><?= $row['tujuan'] ?></td>
                                        <td><div class="text-truncate" style="max-width: 180px;"><?= $row['perihal'] ?></div></td>
                                        <td class="text-center">
                                            <div class="btn-group" onclick="event.stopPropagation();">
                                                <button class="btn btn-sm btn-outline-primary btn-round me-2" onclick="showDetail(this.closest('tr'))">Detail</button>
                                                <a href="agendaadmin.php?hapus=true&id=<?= $row['idmasuk'] ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Hapus data ini?')">
                                                    <i class="fas fa-trash"></i>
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

                <div id="boxDetail" class="card d-none mb-5 border-top border-primary border-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <span class="fw-bold text-primary"><i class="fas fa-file-alt me-2"></i>Rincian Arsip</span>
                        <button class="btn-close" onclick="tutupDetail()"></button>
                    </div>
                    <div class="card-body bg-light">
                        <div id="areaDownload" class="mx-auto shadow p-4 mb-4" style="max-width: 800px;">
                            <div class="row g-4">
                                <div class="col-md-6 border-bottom pb-2">
                                    <label class="text-muted small fw-bold">NOMOR SURAT</label>
                                    <h5 id="d_no" class="fw-bold text-dark mb-0"></h5>
                                </div>
                                <div class="col-md-6 text-md-end border-bottom pb-2">
                                    <label class="text-muted small fw-bold">TANGGAL</label>
                                    <h6 id="d_tgl" class="text-dark mb-0"></h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small fw-bold">ASAL INSTANSI</label>
                                    <h6 id="d_asal" class="fw-bold mb-0"></h6>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <label class="text-muted small fw-bold">DITUJUKAN KEPADA</label>
                                    <h6 id="d_tujuan" class="fw-bold text-info mb-0"></h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small fw-bold">STATUS</label>
                                    <h6 id="d_status" class="text-success fw-bold mb-0"></h6>
                                </div>
                                <div class="col-12 mt-3">
                                    <label class="text-muted small fw-bold">PERIHAL</label>
                                    <p id="d_perihal" class="fw-bold text-primary fs-5 mb-0"></p>
                                </div>
                                <div class="col-12 bg-white p-3 rounded border">
                                    <label class="text-muted small fw-bold">KETERANGAN</label>
                                    <p id="d_ket" class="text-secondary mb-0 small"></p>
                                </div>
                                <div class="col-12 text-center mt-4">
                                    <div id="fileArea"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-secondary btn-round me-2" onclick="tutupDetail()">Tutup</button>
                            <button class="btn btn-danger btn-round" onclick="cetakPDF()"><i class="fas fa-file-pdf me-2"></i>Ekspor PDF</button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div class="modal fade" id="modalPreview" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="modalTitle">Digital Preview</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0 bg-secondary">
                    <iframe id="previewFrame" class="preview-container" frameborder="0"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../js/scripts.js"></script>
    <script>
        const modalPreview = new bootstrap.Modal(document.getElementById('modalPreview'));
        const previewFrame = document.getElementById('previewFrame');

        function showDetail(row) {
            document.getElementById('boxDetail').classList.remove('d-none');
            document.getElementById('d_no').innerText = row.dataset.no;
            document.getElementById('d_tgl').innerText = row.dataset.tgl;
            document.getElementById('d_asal').innerText = row.dataset.asal;
            document.getElementById('d_tujuan').innerText = row.dataset.tujuan;
            document.getElementById('d_status').innerText = row.dataset.status;
            document.getElementById('d_perihal').innerText = row.dataset.perihal;
            document.getElementById('d_ket').innerText = row.dataset.ket;

            const file = row.dataset.file;
            const fileArea = document.getElementById('fileArea');

            if(file && file !== "") {
                const path = "../../file_surat/" + file;
                const ext = file.split('.').pop().toLowerCase();
                const icon = (ext === 'pdf') ? 'fa-file-pdf text-danger' : 'fa-file-image text-primary';
                
                fileArea.innerHTML = `
                    <div class="p-3 border rounded bg-white shadow-sm d-inline-block w-100" style="max-width: 350px;">
                        <i class="fas ${icon} fa-2x mb-2"></i>
                        <p class="small text-muted text-truncate mb-2">${file}</p>
                        <button class="btn btn-primary btn-sm w-100 rounded-pill" onclick="openFile('${path}', '${file}')">
                            <i class="fas fa-eye me-1"></i> Lihat Berkas
                        </button>
                    </div>`;
            } else {
                fileArea.innerHTML = `<div class="alert alert-warning border-0 small py-2">Berkas tidak ada.</div>`;
            }
            document.getElementById('boxDetail').scrollIntoView({ behavior: 'smooth' });
        }

        function openFile(path, name) {
            document.getElementById('modalTitle').innerText = name;
            const ext = name.split('.').pop().toLowerCase();
            if (ext === 'pdf') {
                previewFrame.src = path + "#toolbar=0&navpanes=0&scrollbar=0";
            } else {
                previewFrame.src = path;
            }
            modalPreview.show();
        }

        function tutupDetail() {
            document.getElementById('boxDetail').classList.add('d-none');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function cetakPDF() {
            const { jsPDF } = window.jspdf;
            const target = document.getElementById('areaDownload');
            html2canvas(target, { scale: 2 }).then(canvas => {
                const pdf = new jsPDF('p', 'mm', 'a4');
                const imgData = canvas.toDataURL('image/png');
                pdf.addImage(imgData, 'PNG', 0, 10, 210, (canvas.height * 210) / canvas.width);
                pdf.save("Detail-Surat.pdf");
            });
        }

        document.getElementById('modalPreview').addEventListener('hidden.bs.modal', () => { previewFrame.src = ""; });
    </script>
</body>
</html>