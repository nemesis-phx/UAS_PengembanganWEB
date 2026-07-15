<?php
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// Sanitize parameter
$id = mysqli_real_escape_string($conn, $_GET['id']);

// Fetch type before deleting to know where to redirect
$res = mysqli_query($conn, "SELECT tipe_event FROM events WHERE id = '$id'");
$row = mysqli_fetch_assoc($res);
$tipe_event = $row ? $row['tipe_event'] : '';

// Delete query
$query = "DELETE FROM events WHERE id = '$id'";
mysqli_query($conn, $query);

// Determine dynamic redirect mapping based on event type
$redirect_map = [
    'Seminar' => 'seminar.php',
    'Workshop' => 'workshop.php',
    'Lomba' => 'lomba.php',
    'Pelatihan' => 'pelatihan.php'
];
$redirect_page = isset($redirect_map[$tipe_event]) ? $redirect_map[$tipe_event] : 'dashboard.php';

header("Location: $redirect_page?status=sukses_hapus");
exit;
?>