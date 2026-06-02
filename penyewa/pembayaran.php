<?php 
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'penyewa') {
    header("Location: ../auth/login.php");
    exit;
}
require_once '../config/database.php';
$id_user = $_SESSION['id_user'];

if (!isset($_GET['kode'])) {
    die("<script>alert('Kode Booking tidak ditemukan!'); window.location.href='riwayat_booking.php';</script>");
}

$kode_booking = $_GET['kode'];
$kode_like = $kode_booking . "%"; // Mencari BK-xxx-1, BK-xxx-2, dst.
$total_tagihan = 0;

$stmt = $conn->prepare("SELECT total_bayar FROM booking WHERE kode_booking LIKE ? AND id_user = ?");
$stmt->execute([$kode_like, $id_user]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$data) {
    die("<script>alert('Data tidak valid!'); window.location.href='riwayat_booking.php';</script>");
}

foreach ($data as $row) {
    $total_tagihan += $row['total_bayar'];
}

include '../includes/header.php'; 
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<div class="container py-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-4 p-4 p-md-5 text-center">
                <h5 class="text-muted fw-semibold mb-2">Total Tagihan</h5>
                <h1 class="text-hijau fw-bold mb-4" style="font-size: 2.8rem;">
                    Rp <?= number_format($total_tagihan, 0, ',', '.') ?>
                </h1>
                <hr class="mb-4">
                <h5 class="fw-bold text-birutua mb-3">Scan QRIS Berikut</h5>
                <div class="qris-wrapper mb-3 p-3 border rounded-4 shadow-sm d-inline-block" style="background-color: #f8f9fa;">
                    <img src="../Assets/images/qris-mahendra.jpeg" alt="QRIS" class="img-fluid rounded-3" style="max-width: 250px;">
                </div>
                <p class="text-muted small mb-4 px-3">Buka aplikasi E-Wallet kamu, lalu scan kode QR di atas.</p>
                
                <form action="proses_upload_bukti.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="kode_booking" value="<?= htmlspecialchars($kode_booking) ?>">
                    
                    <div id="btnSudahBayarContainer">
                        <button type="button" class="btn btn-hijau btn-lg w-100 rounded-pill shadow fw-bold" onclick="tampilkanUpload()">Saya Sudah Bayar</button>
                    </div>
                    
                    <div id="uploadFormContainer" style="display: none;" class="mt-4 text-start animate__animated animate__fadeInUp">
                        <div class="p-3 border rounded-3 bg-light mb-3">
                            <label for="bukti_bayar" class="form-label fw-bold text-birutua mb-2">📸 Upload Bukti</label>
                            <input class="form-control" type="file" id="bukti_bayar" name="bukti_bayar" accept="image/png, image/jpeg, image/jpg" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow fw-bold">Kirim Bukti Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
function tampilkanUpload() {
    document.getElementById('btnSudahBayarContainer').style.display = 'none';
    document.getElementById('uploadFormContainer').style.display = 'block';
}
</script>
<?php include '../includes/footer.php'; ?>