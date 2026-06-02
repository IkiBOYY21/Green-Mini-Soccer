<?php
session_start();
// Cek apakah user sudah login dan rolenya adalah admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../Auth/login.php");
    exit;
}
include '../Includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-birutua fw-bold">Dashboard Admin</h2>
        <span class="badge bg-hijau px-3 py-2 fs-6">Hai, <?= htmlspecialchars($_SESSION['nama']) ?>!</span>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-3 text-center">
                <div class="card-body">
                    <h1 class="display-4 mb-3">📅</h1>
                    <h5 class="card-title fw-bold text-birutua">Total Booking</h5>
                    <p class="display-5 text-hijau fw-bold mb-0">0</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-3 text-center">
                <div class="card-body">
                    <h1 class="display-4 mb-3">👥</h1>
                    <h5 class="card-title fw-bold text-birutua">Total Pelanggan</h5>
                    <p class="display-5 text-hijau fw-bold mb-0">0</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-3 text-center">
                <div class="card-body">
                    <h1 class="display-4 mb-3">💰</h1>
                    <h5 class="card-title fw-bold text-birutua">Pendapatan</h5>
                    <p class="display-6 text-hijau fw-bold mb-0">Rp 0</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../Includes/footer.php'; ?>