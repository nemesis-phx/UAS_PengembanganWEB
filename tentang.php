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
    <title>Tentang Sistem - Smart Event Campus</title>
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
    <!-- Header Page -->
    <div class="mb-4">
        <h3 class="font-bold mb-1"><i class="bi bi-info-circle-fill text-primary me-2"></i>Tentang Sistem</h3>
        <p class="text-muted small mb-0">Informasi detail mengenai aplikasi Smart Event Campus yang digunakan untuk pengelolaan agenda universitas.</p>
    </div>

    <div class="row">
        <!-- System Description Card -->
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm p-4">
                <h4 class="font-bold mb-3 text-white"><i class="bi bi-cpu text-primary me-2"></i>Smart Event Campus</h4>
                <p class="text-muted">
                    Aplikasi <strong>Smart Event Campus</strong> adalah sebuah platform berbasis web yang dirancang khusus untuk memfasilitasi administrasi kampus dalam pencatatan, pengorganisasian, dan pengelolaan agenda kegiatan akademik dan kemahasiswaan secara dinamis dan terstruktur. Melalui sistem ini, pihak universitas dapat mengelola informasi mengenai berbagai kegiatan penting seperti seminar, workshop, lomba kompetisi, serta pelatihan pengembangan minat dan bakat mahasiswa dalam satu wadah yang terintegrasi.
                </p>
                <p class="text-muted">
                    Sistem ini dirancang untuk menggantikan pola pencatatan agenda manual konvensional yang rentan terhadap risiko duplikasi jadwal, kehilangan berkas fisik, dan ketidakakuratan data. Dengan sentralisasi digital, administrator kampus dapat memantau kuantitas serta mengevaluasi penyelenggaraan kegiatan dari waktu ke waktu secara real-time. Hal ini mendukung tercapainya visi universitas dalam menyelenggarakan kegiatan kemahasiswaan yang lebih aktif, produktif, berdaya saing tinggi, dan terdokumentasi dengan baik sesuai standar penilaian capaian pembelajaran akademik (CPMK122).
                </p>
                <p class="text-muted">
                    Sistem mencakup empat pilar kegiatan kemahasiswaan utama yang disyaratkan dalam kurikulum akademik:
                </p>
                
                <div class="row g-3 my-2">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-white bg-opacity-5 border border-white border-opacity-10 h-100">
                            <h6 class="font-bold text-success"><i class="bi bi-megaphone-fill me-2"></i>Seminar</h6>
                            <span class="small text-muted">Digunakan untuk merekam informasi seminar umum, kuliah umum ilmiah, bedah buku, dan berbagai seminar karir akademik untuk peningkatan wawasan mahasiswa.</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-white bg-opacity-5 border border-white border-opacity-10 h-100">
                            <h6 class="font-bold text-warning"><i class="bi bi-laptop me-2"></i>Workshop</h6>
                            <span class="small text-muted">Ditujukan untuk mendokumentasikan kegiatan pelatihan praktis, bimbingan teknis (*hands-on coding*), dan pengenalan alat atau teknologi baru bagi mahasiswa.</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-white bg-opacity-5 border border-white border-opacity-10 h-100">
                            <h6 class="font-bold text-info"><i class="bi bi-trophy-fill me-2"></i>Lomba / Kompetisi</h6>
                            <span class="small text-muted">Wadah pencatatan keikutsertaan dan penyelenggaraan kompetisi kreativitas, ajang hackathon, lomba debat, serta kejuaraan olahraga dan seni antar mahasiswa.</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-white bg-opacity-5 border border-white border-opacity-10 h-100">
                            <h6 class="font-bold text-danger"><i class="bi bi-person-fill-up me-2"></i>Pelatihan</h6>
                            <span class="small text-muted">Dikhususkan untuk pelatihan pengembangan kepemimpinan, manajemen organisasi, bela negara, serta pembekalan soft skill bagi pengurus organisasi mahasiswa.</span>
                        </div>
                    </div>
                </div>

                <h5 class="font-bold mt-4 mb-2 text-white">Teknologi Pendukung Sistem:</h5>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-secondary py-2 px-3 rounded-3"><i class="bi bi-code-slash me-1"></i>HTML5 & CSS3</span>
                    <span class="badge bg-secondary py-2 px-3 rounded-3"><i class="bi bi-bootstrap me-1"></i>Bootstrap 5</span>
                    <span class="badge bg-secondary py-2 px-3 rounded-3"><i class="bi bi-filetype-php me-1"></i>PHP Native</span>
                    <span class="badge bg-secondary py-2 px-3 rounded-3"><i class="bi bi-database me-1"></i>MySQL (MariaDB)</span>
                    <span class="badge bg-secondary py-2 px-3 rounded-3"><i class="bi bi-window me-1"></i>XAMPP Server</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
