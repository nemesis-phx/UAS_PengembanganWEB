<?php
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// Fetch dynamic counts from the database
$query_all = mysqli_query($conn, "SELECT COUNT(*) as total FROM events");
$count_all = mysqli_fetch_assoc($query_all)['total'];

$query_sem = mysqli_query($conn, "SELECT COUNT(*) as total FROM events WHERE tipe_event = 'Seminar'");
$count_sem = mysqli_fetch_assoc($query_sem)['total'];

$query_wrk = mysqli_query($conn, "SELECT COUNT(*) as total FROM events WHERE tipe_event = 'Workshop'");
$count_wrk = mysqli_fetch_assoc($query_wrk)['total'];

$query_lmb = mysqli_query($conn, "SELECT COUNT(*) as total FROM events WHERE tipe_event = 'Lomba'");
$count_lmb = mysqli_fetch_assoc($query_lmb)['total'];

$query_plh = mysqli_query($conn, "SELECT COUNT(*) as total FROM events WHERE tipe_event = 'Pelatihan'");
$count_plh = mysqli_fetch_assoc($query_plh)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Smart Event Campus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body>

<div class="blob-container">
    <div class="glowing-blob blob-1"></div>
    <div class="glowing-blob blob-2"></div>
    <div class="glowing-blob blob-3"></div>
</div>

<?php include "navbar.php"; ?>

<div class="container mt-5">
    <!-- Welcome section -->
    <div class="row mb-4">
        <div class="col">
            <div class="welcome-box p-4 rounded-4 shadow-sm text-white">
                <h2>Selamat Datang Kembali, Administrator!</h2>
                <p class="mb-0 text-white-50">Kelola dan pantau agenda kegiatan kampus seperti seminar, workshop, lomba, dan pelatihan mahasiswa melalui portal Smart Event Campus.</p>
            </div>
        </div>
    </div>

    <!-- Stats row 1 -->
    <div class="row">
        <!-- Total Events Card -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm stat-card border-0 rounded-4 overflow-hidden card-mahasiswa">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase tracking-wider mb-1 font-semibold text-muted text-card-title">Total Kegiatan</h6>
                        <h2 class="display-5 font-bold mb-0"><?= $count_all; ?></h2>
                    </div>
                    <div class="icon-shape rounded-4 bg-primary-subtle text-primary p-3">
                        <i class="bi bi-calendar3 fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Seminar Card -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm stat-card border-0 rounded-4 overflow-hidden card-dosen">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase tracking-wider mb-1 font-semibold text-muted text-card-title">Kegiatan Seminar</h6>
                        <h2 class="display-5 font-bold mb-0"><?= $count_sem; ?></h2>
                    </div>
                    <div class="icon-shape rounded-4 bg-success-subtle text-success p-3">
                        <i class="bi bi-megaphone-fill fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Workshop Card -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm stat-card border-0 rounded-4 overflow-hidden card-matakuliah">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase tracking-wider mb-1 font-semibold text-muted text-card-title">Kegiatan Workshop</h6>
                        <h2 class="display-5 font-bold mb-0"><?= $count_wrk; ?></h2>
                    </div>
                    <div class="icon-shape rounded-4 bg-warning-subtle text-warning p-3">
                        <i class="bi bi-laptop-fill fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats row 2 -->
    <div class="row">
        <!-- Lomba Card -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm stat-card border-0 rounded-4 overflow-hidden card-jadwal">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase tracking-wider mb-1 font-semibold text-muted text-card-title">Kompetisi / Lomba</h6>
                        <h2 class="display-5 font-bold mb-0"><?= $count_lmb; ?></h2>
                    </div>
                    <div class="icon-shape rounded-4 bg-info-subtle text-info p-3">
                        <i class="bi bi-trophy-fill fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pelatihan Card -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm stat-card border-0 rounded-4 overflow-hidden card-fasilitas">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase tracking-wider mb-1 font-semibold text-muted text-card-title">Pelatihan Mahasiswa</h6>
                        <h2 class="display-5 font-bold mb-0"><?= $count_plh; ?></h2>
                    </div>
                    <div class="icon-shape rounded-4 bg-danger-subtle text-danger p-3">
                        <i class="bi bi-person-fill-up fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links / Shortcuts -->
    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="card-title font-bold mb-3"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Aksi Cepat</h5>
                    <p class="text-muted">Akses cepat untuk mengelola agenda kegiatan di lingkungan kampus.</p>
                    <div class="d-grid gap-2">
                        <a href="seminar.php" class="btn btn-outline-primary d-flex align-items-center justify-content-between py-2 rounded-3">
                            <span><i class="bi bi-megaphone-fill me-2 text-success"></i>Kelola Kegiatan Seminar</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="workshop.php" class="btn btn-outline-primary d-flex align-items-center justify-content-between py-2 rounded-3">
                            <span><i class="bi bi-laptop me-2 text-warning"></i>Kelola Kegiatan Workshop</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="lomba.php" class="btn btn-outline-primary d-flex align-items-center justify-content-between py-2 rounded-3">
                            <span><i class="bi bi-trophy me-2 text-info"></i>Kelola Kompetisi / Lomba</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="pelatihan.php" class="btn btn-outline-primary d-flex align-items-center justify-content-between py-2 rounded-3">
                            <span><i class="bi bi-person-fill-up me-2 text-danger"></i>Kelola Pelatihan Mahasiswa</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="card-title font-bold mb-3"><i class="bi bi-info-circle-fill text-info me-2"></i>Informasi Sistem</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                            <span class="text-muted">Versi Aplikasi</span>
                            <span class="badge bg-secondary rounded-pill">v1.3-Events</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                            <span class="text-muted">Database Engine</span>
                            <span class="badge bg-success rounded-pill">MariaDB (XAMPP)</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                            <span class="text-muted">Status Koneksi</span>
                            <span class="badge bg-primary rounded-pill">Terhubung</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>