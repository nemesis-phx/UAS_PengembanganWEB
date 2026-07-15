<?php
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM events WHERE id = '$id'");
$d = mysqli_fetch_array($query);

if (!$d) {
    header("Location: dashboard.php");
    exit;
}

// Determine dynamic back redirect mapping based on event type
$back_map = [
    'Seminar' => 'seminar.php',
    'Workshop' => 'workshop.php',
    'Lomba' => 'lomba.php',
    'Pelatihan' => 'pelatihan.php'
];
$back_page = isset($back_map[$d['tipe_event']]) ? $back_map[$d['tipe_event']] : 'dashboard.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kegiatan - Smart Event Campus</title>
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
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-lg edit-card border-0">
                <div class="card-header bg-primary text-white py-3 border-0">
                    <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Data Kegiatan Kampus</h4>
                </div>
                <div class="card-body p-4">
                    <form action="update.php" method="POST" autocomplete="off">
                        <input type="hidden" name="id" value="<?= $d['id']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label font-semibold"><i class="bi bi-bookmark-star-fill me-1"></i>Nama Event / Kegiatan</label>
                            <input type="text" name="nama_event" class="form-control" value="<?= htmlspecialchars($d['nama_event']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label font-semibold"><i class="bi bi-tag-fill me-1"></i>Tipe Kegiatan</label>
                            <select name="tipe_event" class="form-select" required>
                                <option value="Seminar" <?= $d['tipe_event'] == 'Seminar' ? 'selected' : ''; ?>>Seminar</option>
                                <option value="Workshop" <?= $d['tipe_event'] == 'Workshop' ? 'selected' : ''; ?>>Workshop</option>
                                <option value="Lomba" <?= $d['tipe_event'] == 'Lomba' ? 'selected' : ''; ?>>Lomba</option>
                                <option value="Pelatihan" <?= $d['tipe_event'] == 'Pelatihan' ? 'selected' : ''; ?>>Pelatihan</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label font-semibold"><i class="bi bi-calendar-event me-1"></i>Tanggal Pelaksanaan</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= $d['tanggal']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label font-semibold"><i class="bi bi-geo-alt-fill me-1"></i>Tempat / Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" value="<?= htmlspecialchars($d['lokasi']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-semibold"><i class="bi bi-card-text me-1"></i>Deskripsi Singkat</label>
                            <textarea name="deskripsi" rows="3" class="form-control" required><?= htmlspecialchars($d['deskripsi']); ?></textarea>
                        </div>
                        
                        <div class="d-flex gap-2 justify-content-end mt-4">
                            <a href="<?= $back_page; ?>" class="btn btn-secondary px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-4">Update Kegiatan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>