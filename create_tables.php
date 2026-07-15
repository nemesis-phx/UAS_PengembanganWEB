<?php
include "koneksi.php";

echo "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);'>";
echo "<h2 style='color: #4f46e5; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0;'>Smart Event Campus - Database Setup Assistant</h2>";

// Clean up old legacy tables if they exist
$legacy_tables = ['jadwal', 'fasilitas', 'mahasiswa', 'dosen', 'matakuliah'];
foreach ($legacy_tables as $table) {
    mysqli_query($conn, "DROP TABLE IF EXISTS `$table` CASCADE;");
}
echo "<p style='color: #d97706;'>🧹 Mengosongkan tabel lama...</p>";

// 1. Create users table
$q_users = "CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(100) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (mysqli_query($conn, $q_users)) {
    echo "<p style='color: green;'>✔ Tabel <b>users</b> berhasil divalidasi/dibuat.</p>";
} else {
    echo "<p style='color: red;'>✘ Gagal membuat tabel users: " . mysqli_error($conn) . "</p>";
}

// Seed admin user
mysqli_query($conn, "INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`) VALUES
    (1, 'admin', 'admin', 'Administrator')
    ON DUPLICATE KEY UPDATE `username`=`username`;");
echo "<p style='color: blue;'>↳ Data administrator default berhasil di-seed (admin/admin).</p>";

// 2. Create events table
$q_events = "CREATE TABLE IF NOT EXISTS `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_event` varchar(150) NOT NULL,
  `tipe_event` enum('Seminar', 'Workshop', 'Lomba', 'Pelatihan') NOT NULL,
  `tanggal` date NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (mysqli_query($conn, $q_events)) {
    echo "<p style='color: green;'>✔ Tabel <b>events</b> berhasil divalidasi/dibuat.</p>";
} else {
    echo "<p style='color: red;'>✘ Gagal membuat tabel events: " . mysqli_error($conn) . "</p>";
}

// Seed default events
$chk_events = mysqli_query($conn, "SELECT COUNT(*) as total FROM events");
$r_chk = mysqli_fetch_assoc($chk_events);
if ($r_chk['total'] == 0) {
    mysqli_query($conn, "INSERT INTO `events` (`id`, `nama_event`, `tipe_event`, `tanggal`, `lokasi`, `deskripsi`) VALUES
        (1, 'Seminar Nasional AI & Future Tech', 'Seminar', '2026-08-15', 'Aula Utama Lantai 3', 'Seminar mengenai perkembangan AI di masa depan dan dampaknya pada industri kreatif.'),
        (2, 'Workshop UI/UX Design with Figma', 'Workshop', '2026-08-20', 'Lab Komputer Desain', 'Workshop praktis merancang antarmuka aplikasi mobile menggunakan figma.'),
        (3, 'Lomba Web Development Hackathon', 'Lomba', '2026-09-05', 'Gedung Rektorat Lt. 2', 'Kompetisi hackathon membuat web app inovatif bertema Green Campus dalam waktu 24 jam.'),
        (4, 'Pelatihan Kepemimpinan Mahasiswa', 'Pelatihan', '2026-09-12', 'R. Rapat Senat Kampus', 'Pelatihan kepemimpinan dan manajemen organisasi untuk pengurus BEM dan Himpunan.')");
    echo "<p style='color: blue;'>↳ Data default event berhasil di-seed.</p>";
}

echo "<hr style='border: 0; border-top: 1px solid #eee; margin: 20px 0;'>";
echo "<div style='text-align: center;'>";
echo "<p style='font-weight: bold; color: green;'>Setup Database Smart Event Campus Berhasil Selesai!</p>";
echo "<a href='dashboard.php' style='display: inline-block; padding: 10px 20px; background-color: #4f46e5; color: white; text-decoration: none; border-radius: 6px; font-weight: bold;'>Buka Dashboard Utama</a>";
echo "</div>";
echo "</div>";
?>
