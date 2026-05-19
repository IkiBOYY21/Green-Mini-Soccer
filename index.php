<?php 
// Memanggil header
include 'includes/header.php'; 
?>

<div class="hero-section">
    <div class="container">
        <h1 class="display-3 fw-bold mb-4">Main Sepak Bola<br><span class="text-hijau">Lebih Mudah & Cepat</span></h1>
        <p class="lead mb-5 mx-auto" style="max-width: 600px;">Fasilitas lapangan sintetik premium dengan pencahayaan LED. Cek ketersediaan jadwal secara real-time dan booking sekarang juga!</p>
        <?php if(!isset($_SESSION['id_user'])): ?>
            <a href="auth/register.php" class="btn btn-hijau btn-lg px-5 py-3 rounded-pill shadow">Mulai Booking Lapangan</a>
        <?php else: ?>
            <a href="penyewa/index.php" class="btn btn-hijau btn-lg px-5 py-3 rounded-pill shadow">Lihat Jadwal Hari Ini</a>
        <?php endif; ?>
    </div>
</div>

<div class="container py-5 my-4">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-birutua">Kenapa Memilih Kami?</h2>
        <div class="bg-hijau mx-auto mt-2" style="height: 4px; width: 60px; border-radius: 2px;"></div>
    </div>
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 py-4">
                <div class="card-body">
                    <h1 class="display-4 mb-3">🏟️</h1>
                    <h5 class="card-title fw-bold text-birutua">Rumput Sintetis FIFA</h5>
                    <p class="card-text text-muted">Kualitas rumput terbaik yang aman dan nyaman untuk bermanuver.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 py-4">
                <div class="card-body">
                    <h1 class="display-4 mb-3">⏱️</h1>
                    <h5 class="card-title fw-bold text-birutua">Booking 24 Jam</h5>
                    <p class="card-text text-muted">Sistem otomatis memungkinkan kamu memesan lapangan kapan saja dari mana saja.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 py-4">
                <div class="card-body">
                    <h1 class="display-4 mb-3">🚿</h1>
                    <h5 class="card-title fw-bold text-birutua">Fasilitas Lengkap</h5>
                    <p class="card-text text-muted">Ruang ganti bersih, shower air hangat, mushola, dan area parkir luas.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Memanggil footer
include 'includes/footer.php'; 
?>