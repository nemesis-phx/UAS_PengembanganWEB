CREATE DATABASE IF NOT EXISTS `smart_campus`;
USE `smart_campus`;

-- Table structure for table `users`
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(100) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seeding default admin user (admin / admin)
INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', 'admin', 'Administrator')
ON DUPLICATE KEY UPDATE `username`=`username`;

-- Table structure for table `events`
CREATE TABLE IF NOT EXISTS `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_event` varchar(150) NOT NULL,
  `tipe_event` enum('Seminar', 'Workshop', 'Lomba', 'Pelatihan') NOT NULL,
  `tanggal` date NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seeding sample events
INSERT INTO `events` (`id`, `nama_event`, `tipe_event`, `tanggal`, `lokasi`, `deskripsi`) VALUES
(1, 'Seminar Nasional AI & Future Tech', 'Seminar', '2026-08-15', 'Aula Utama Lantai 3', 'Seminar mengenai perkembangan AI di masa depan dan dampaknya pada industri kreatif.'),
(2, 'Workshop UI/UX Design with Figma', 'Workshop', '2026-08-20', 'Lab Komputer Desain', 'Workshop praktis merancang antarmuka aplikasi mobile menggunakan figma.'),
(3, 'Lomba Web Development Hackathon', 'Lomba', '2026-09-05', 'Gedung Rektorat Lt. 2', 'Kompetisi hackathon membuat web app inovatif bertema Green Campus dalam waktu 24 jam.'),
(4, 'Pelatihan Kepemimpinan Mahasiswa', 'Pelatihan', '2026-09-12', 'R. Rapat Senat Kampus', 'Pelatihan kepemimpinan dan manajemen organisasi untuk pengurus BEM dan Himpunan.')
ON DUPLICATE KEY UPDATE `nama_event`=`nama_event`;
