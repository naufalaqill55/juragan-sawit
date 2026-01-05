<?php
include 'koneksi.php';
$id_p = $_GET['id'];

$query = mysqli_query($conn, "SELECT pesanan.*, armada.nama, armada.harga, armada.id as id_mobil 
                              FROM pesanan 
                              JOIN armada ON pesanan.id_armada = armada.id 
                              WHERE pesanan.id_pesanan = '$id_p'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Selesaikan Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 500px; border-radius: 20px;">
        <div class="card-body p-4 text-center">
            <h4 class="fw-bold mb-4">Pilih Metode Pembayaran</h4>
            <div class="alert alert-warning py-2">
                <small class="d-block">Total Tagihan:</small>
                <h3 class="fw-bold m-0 text-dark">Rp <?php echo number_format($data['harga']); ?></h3>
            </div>
            
            <div class="list-group mb-4">
                <button class="list-group-item list-group-item-action p-3 d-flex align-items-center" onclick="bayar('QRIS')">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" width="50" class="me-3">
                    <span class="fw-bold">QRIS (Otomatis)</span>
                </button>
                <button class="list-group-item list-group-item-action p-3 d-flex align-items-center" onclick="bayar('Cash')">
                    <span class="me-3 fs-3">💵</span>
                    <span class="fw-bold">Bayar Tunai di Kantor</span>
                </button>
            </div>

            <form action="proses_selesai.php" method="GET" id="formSelesai">
                <input type="hidden" name="id" value="<?php echo $data['id_pesanan']; ?>">
                <input type="hidden" name="id_mobil" value="<?php echo $data['id_mobil']; ?>">
                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">KONFIRMASI PEMBAYARAN</button>
            </form>
            
            <a href="index.php" class="btn btn-link text-muted mt-3 text-decoration-none small">Batal Sewa</a>
        </div>
    </div>
</div>

<script>
function bayar(metode) {
    alert("Instruksi " + metode + " berhasil dibuat. Silakan selesaikan!");
}
</script>
</body>
</html>