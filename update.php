<?php
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// Sanitize inputs
$id = mysqli_real_escape_string($conn, $_POST['id']);
$nama_event = mysqli_real_escape_string($conn, $_POST['nama_event']);
$tipe_event = mysqli_real_escape_string($conn, $_POST['tipe_event']);
$tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
$lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
$deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

// Update query
$query = "UPDATE events SET 
            nama_event = '$nama_event', 
            tipe_event = '$tipe_event', 
            tanggal = '$tanggal', 
            lokasi = '$lokasi', 
            deskripsi = '$deskripsi' 
          WHERE id = '$id'";
          
mysqli_query($conn, $query);

// Determine dynamic redirect mapping based on event type
$redirect_map = [
    'Seminar' => 'seminar.php',
    'Workshop' => 'workshop.php',
    'Lomba' => 'lomba.php',
    'Pelatihan' => 'pelatihan.php'
];
$redirect_page = isset($redirect_map[$tipe_event]) ? $redirect_map[$tipe_event] : 'dashboard.php';

header("Location: $redirect_page?status=sukses_update");
exit;
?>