<?php
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pelatihan - Smart Event Campus</title>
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

<div class="container mt-4 pb-5">
    <!-- Action Notifications -->
    <?php if (isset($_GET['status'])): ?>
        <div class="alert-custom-wrapper mb-3">
            <?php if ($_GET['status'] == 'sukses_simpan'): ?>
                <div class="alert alert-success border-0 alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> Pelatihan baru berhasil disimpan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif ($_GET['status'] == 'sukses_hapus'): ?>
                <div class="alert alert-danger border-0 alert-dismissible fade show" role="alert">
                    <i class="bi bi-trash-fill me-2"></i> Data pelatihan berhasil dihapus!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif ($_GET['status'] == 'sukses_update'): ?>
                <div class="alert alert-info border-0 alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i> Data pelatihan berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Header Page -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="font-bold mb-1"><i class="bi bi-person-fill-up text-danger me-2"></i>Kelola Pelatihan Mahasiswa</h3>
            <p class="text-muted small mb-0">Catat, ubah, hapus, dan lihat agenda kegiatan pelatihan pengembangan skill mahasiswa.</p>
        </div>
        <!-- Search bar -->
        <div class="col-md-3">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" id="searchPelatihan" class="form-control border-start-0 ps-0" placeholder="Cari pelatihan...">
            </div>
        </div>
    </div>

    <!-- Input Form Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header py-3">
            <h5 class="mb-0 font-semibold"><i class="bi bi-plus-circle-fill text-success me-2"></i>Catat Pelatihan Baru</h5>
        </div>
        <div class="card-body p-4">
            <form action="simpan.php" method="POST" autocomplete="off">
                <!-- Hidden event type set to Pelatihan -->
                <input type="hidden" name="tipe_event" value="Pelatihan">
                
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label"><i class="bi bi-bookmark-star-fill me-1"></i>Nama Pelatihan</label>
                        <input type="text" name="nama_event" placeholder="Contoh: Pelatihan Kepemimpinan Dasar Mahasiswa (LKMM-TD)" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label"><i class="bi bi-calendar-event me-1"></i>Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label"><i class="bi bi-geo-alt-fill me-1"></i>Tempat / Lokasi</label>
                        <input type="text" name="lokasi" placeholder="Contoh: R. Teori Rektorat Lt. 3" class="form-control" required>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label"><i class="bi bi-card-text me-1"></i>Deskripsi Singkat</label>
                        <input type="text" name="deskripsi" placeholder="Tuliskan tujuan pelatihan atau sertifikasi yang diperoleh" class="form-control" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-success px-4 py-2.5 font-semibold">
                        <i class="bi bi-check-circle-fill me-2"></i>Simpan Pelatihan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm" id="data-table">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-semibold"><i class="bi bi-table text-primary me-2"></i>Daftar Pelatihan Terdaftar</h5>
            <?php
            $q_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM events WHERE tipe_event = 'Pelatihan'");
            $r_count = mysqli_fetch_assoc($q_count);
            $total_pelatihan = $r_count['total'];
            ?>
            <span class="badge bg-danger px-3 py-2 rounded-pill font-semibold"><?= $total_pelatihan; ?> Pelatihan</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover" id="pelatihanTable">
                    <thead>
                        <tr>
                            <th style="width: 70px;" class="text-center">No</th>
                            <th>Nama Pelatihan</th>
                            <th>Tanggal & Lokasi</th>
                            <th class="d-none d-md-table-cell">Deskripsi / Sertifikasi</th>
                            <th style="width: 130px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $data = mysqli_query($conn, "SELECT * FROM events WHERE tipe_event = 'Pelatihan' ORDER BY id DESC");
                        $count = mysqli_num_rows($data);

                        if ($count > 0) {
                            while ($d = mysqli_fetch_array($data)) {
                        ?>
                        <tr>
                            <td class="text-center font-semibold text-muted"><?= $no++; ?></td>
                            <td class="font-bold text-white"><?= htmlspecialchars($d['nama_event']); ?></td>
                            <td>
                                <div class="font-semibold"><i class="bi bi-calendar-event me-1.5 text-muted"></i><?= date('d-m-Y', strtotime($d['tanggal'])); ?></div>
                                <div class="small text-muted mt-1"><i class="bi bi-geo-alt-fill me-1.5 text-danger"></i><?= htmlspecialchars($d['lokasi']); ?></div>
                            </td>
                            <td class="small text-muted d-none d-md-table-cell" style="max-width: 300px;"><?= htmlspecialchars($d['deskripsi']); ?></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="edit.php?id=<?= $d['id']; ?>" class="btn btn-primary btn-sm px-2 px-md-3 py-2 text-white">
                                        <i class="bi bi-pencil-square"></i> <span class="d-none d-md-inline">Edit</span>
                                    </a>
                                    <a href="hapus.php?id=<?= $d['id']; ?>" class="btn btn-danger btn-sm px-2 px-md-3 py-2 text-white" onclick="return confirm('Apakah Anda yakin ingin menghapus pelatihan ini?')">
                                        <i class="bi bi-trash-fill"></i> <span class="d-none d-md-inline">Hapus</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                        ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                Belum ada agenda pelatihan terdaftar.
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Live filter search for Pelatihan
    document.getElementById('searchPelatihan').addEventListener('keyup', function() {
        const value = this.value.toLowerCase();
        const rows = document.querySelectorAll('#pelatihanTable tbody tr');
        
        rows.forEach(row => {
            if (row.cells.length > 1) { // Skip empty state row
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(value) ? '' : 'none';
            }
        });
    });
</script>
</body>
</html>
