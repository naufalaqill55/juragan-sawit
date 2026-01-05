<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rental Mobil UNIDA - Real System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --biru-unida: #003366; }
        .card-armada { transition: 0.3s; border-radius: 15px; overflow: hidden; }
        .card-armada:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .img-box { height: 180px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark sticky-top">
        <div class="container"><a class="navbar-brand fw-bold" href="#">UNIT USAHA UNIDA</a></div>
    </nav>

    <div class="container my-5">
        <h2 class="text-center fw-bold mb-5" style="color: var(--biru-unida);">Pilihan Armada Terbaik</h2>
        <div class="row g-4">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM armada");
            while($car = mysqli_fetch_assoc($query)):
                $isAvailable = ($car['status'] == 'Tersedia');
            ?>
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 card-armada <?php echo !$isAvailable ? 'opacity-50' : ''; ?>">
                    <div class="img-box">
                        <img src="https://via.placeholder.com/300x180/003366/FFFFFF?text=<?php echo urlencode($car['nama']); ?>" class="img-fluid">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold mb-1"><?php echo $car['nama']; ?></h6>
                        <p class="small text-muted mb-3">Rp <?php echo number_format($car['harga']); ?> / Hari</p>
                        <button class="btn btn-primary mt-auto fw-bold" 
                                onclick="bukaModal('<?php echo $car['id']; ?>', '<?php echo $car['nama']; ?>')"
                                <?php echo !$isAvailable ? 'disabled' : ''; ?>>
                            <?php echo $isAvailable ? 'SEWA SEKARANG' : 'DIBOOKING'; ?>
                        </button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="modal fade" id="modalBooking" tabindex="-1">
        <div class="modal-dialog">
            <form action="proses_booking.php" method="POST" class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Form Pemesanan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_armada" id="id_armada_input">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Penyewa</label>
                        <input type="text" name="nama_penyewa" class="form-control" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Titik Jemput</label>
                        <input type="text" name="titik_jemput" class="form-control" placeholder="Contoh: Gedung Utama" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Tanggal Sewa</label>
                            <input type="date" name="tgl_sewa" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Tipe Sewa</label>
                            <select name="tipe_sewa" class="form-select">
                                <option value="Lepas Kunci">Lepas Kunci</option>
                                <option value="Dengan Driver">Dengan Driver</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success w-100 fw-bold py-2">LANJUT KE PEMBAYARAN</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function bukaModal(id, nama) {
            document.getElementById('id_armada_input').value = id;
            new bootstrap.Modal(document.getElementById('modalBooking')).show();
        }
    </script>
</body>
</html>