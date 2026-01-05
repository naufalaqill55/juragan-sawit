<?php
include 'koneksi.php';
$id_p = $_GET['id'];
$id_m = $_GET['id_mobil'];

// Set pesanan selesai & mobil kembali tersedia
mysqli_query($conn, "UPDATE pesanan SET status_booking = 'Selesai' WHERE id_pesanan = '$id_p'");
mysqli_query($conn, "UPDATE armada SET status = 'Tersedia' WHERE id = '$id_m'");

header("Location: index.php");
?>