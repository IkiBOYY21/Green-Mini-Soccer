<?php
session_start();
// Proteksi halaman: Pastikan user sudah login dan rolenya adalah 'penyewa'
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'penyewa') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';
include '../includes/header.php';
?>

<div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card shadow border-0 rounded-4" style="max-width: 650px; width: 100%;">
        
        <div class="card-header border-0 bg-light p-4 rounded-top-4" style="background-color: #fdfdfd !important;">
            <h5 class="mb-0 fw-bold text-muted" style="opacity: 0.6;">Selamat Datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h5>
        </div>
        
        <div class="card-body text-center p-5">
            <div class="mb-4">
                <h1 class="display-1">⚽</h1>
            </div>
            
            <h3 class="fw-bold text-birutua mb-3" style="font-size: 2rem;">Siap Untuk Bermain?</h3>
            <p class="text-muted mb-4 px-md-4">
                Silakan cek ketersediaan jadwal dan booking lapangan sintetik premium kami sekarang juga.
            </p>
            
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="booking_kalender.php" class="btn btn-hijau btn-lg px-4 py-2 fw-bold rounded-3 shadow-sm">
                    Booking Lapangan
                </a>
                
                <a href="riwayat_booking.php" class="btn btn-outline-secondary btn-lg px-4 py-2 fw-bold rounded-3 text-muted">
                    Riwayat Booking
                </a>
            </div>
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>