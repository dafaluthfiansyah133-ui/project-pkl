<?php
session_start();
include 'koneksi.php';

// ambil notifikasi
$data = mysqli_query($conn, "SELECT * FROM notifikasi ORDER BY idnotifikasi DESC");

// hitung notif belum dibaca
$jumlah = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM notifikasi WHERE status='belum'")
);

if (!isset($_SESSION['id'])) {
    echo "Anda belum login!";
    exit;
}

$id = $_SESSION['id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data user tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Profil Akun - SB Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">

<!-- TOP NAVBAR -->
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <ul class="navbar-nav ms-auto me-3">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-user fa-fw"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
        </li>
    </ul>
</nav>

<div id="layoutSidenav">
<div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                        Authentication
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="login.php">Login</a>
                                        </nav>
                                    </div>
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                                        Error
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="401.html">401 Page</a>
                                            <a class="nav-link" href="404.html">404 Page</a>
                                            <a class="nav-link" href="500.html">500 Page</a>
                                        </nav>
                                    </div>
                                </nav>
                            </div>
                            <a class="nav-link" href="charts.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Grafik
                            </a>
                            <a class="nav-link" href="arsip_masuk.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-archive"></i></div>
                            Buku Agenda
                            </a>
                            <a class="nav-link active" href="notifikasi.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-bell"></i></div>
                        Notifikasi
                        <span class="badge bg-danger ms-2"><?= $jumlah['total']; ?></span>
                    </a>
                            <a class="nav-link" href="users.php" >
                            <div class="sb-nav-link-icon"><i class="fas fa-archive"></i></div>
                            Users
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

    <!-- CONTENT -->
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">

                <h1 class="mt-4">Profil Akun</h1>

                <!-- FORM PROFIL -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-user-edit me-1"></i>
                        Data Profil
                    </div>
                    <div class="card-body">
                        <form method="post" action="update_profil.php">

                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username"
                                       class="form-control"
                                       value="<?= $data['username']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap"
                                       class="form-control"
                                       value="<?= $data['nama_lengkap']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email"
                                       class="form-control"
                                       value="<?= $data['email']; ?>">
                            </div>

                            <button type="submit" name="update" class="btn btn-success">
                                <i class="fas fa-save me-1"></i> Update Profil
                            </button>
                        </form>
                    </div>
                </div>

                <!-- GANTI PASSWORD -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-key me-1"></i>
                        Ganti Password
                    </div>
                    <div class="card-body">
                        <form method="post" action="ganti_password.php">

                            <div class="mb-3">
                                <label class="form-label">Password Lama</label>
                                <input type="password" name="pass_lama"
                                       class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="pass_baru"
                                       class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="konfirmasi"
                                       class="form-control" required>
                            </div>

                            <button type="submit" name="ganti" class="btn btn-warning">
                                <i class="fas fa-key me-1"></i> Ganti Password
                            </button>
                        </form>
                    </div>
                </div>

                <a href="index.php" class="btn btn-secondary mb-3">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>

            </div>
        </main>

        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid px-4">
                <div class="text-muted small"></div>
            </div>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/scripts.js"></script>
</body>
</html>
