<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitasi input biar gak kena SQL Injection receh
    $nama = mysqli_real_escape_string($conn, $_POST['nama_penyewa']);
    $id_armada = mysqli_real_escape_string($conn, $_POST['id_armada']);
    $tipe = mysqli_real_escape_string($conn, $_POST['tipe_sewa']);
    $jemput = mysqli_real_escape_string($conn, $_POST['titik_jemput']);
    $tgl = mysqli_real_escape_string($conn, $_POST['tgl_sewa']);

    // Simpan pesanan
    $q = "INSERT INTO pesanan (nama_penyewa, id_armada, tipe_sewa, titik_jemput, tgl_sewa, status_booking) 
          VALUES ('$nama', '$id_armada', '$tipe', '$jemput', '$tgl', 'Pending')";
    
    if (mysqli_query($conn, $q)) {
        $id_terakhir = mysqli_insert_id($conn);
        // Tandai mobil lagi diproses
        mysqli_query($conn, "UPDATE armada SET status = 'Terisi' WHERE id = '$id_armada'");
        
        header("Location: pembayaran.php?id=$id_terakhir");
        exit();
    } else {
        die("Waduh, Gagal Booking: " . mysqli_error($conn));
    }
}
?>