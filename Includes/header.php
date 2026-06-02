<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$base_url = "http://localhost/mini-soccer-app"; 

// Deteksi Akurat: Cek apakah user sedang berada di Beranda
$uri = strtolower($_SERVER['REQUEST_URI']);
$is_home = true;
if (strpos($uri, '/auth/') !== false || strpos($uri, '/admin/') !== false || strpos($uri, '/penyewa/') !== false || strpos($uri, 'berita_detail.php') !== false) {
    $is_home = false;
}

// Menentukan class navbar secara dinamis berdasarkan halaman
$navbar_class = $is_home ? "nav-transparent" : "navbar-custom sticky-top shadow-sm py-2";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Mini Soccer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base_url ?>/Assets/css/style.css?v=<?= time(); ?>">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>
<body>

<!-- Navbar Dinamis (Transparan di Home, Biru Tua di halaman lain) -->
<nav class="navbar navbar-expand-lg <?= $navbar_class ?> w-100" style="top: 0; z-index: 1030;">
  <div class="container mt-2 mb-2">
    
    <a class="navbar-brand fw-bold text-white fs-4 d-flex align-items-center" href="<?= $base_url ?>/index.php">
        <span class="me-1" style="color: #28a745;">⚽ Green</span> Mini Soccer
    </a>
    
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center gap-2 mt-3 mt-lg-0">
        
        <li class="nav-item"><a class="nav-pill-outline" href="<?= $base_url ?>/index.php">Home</a></li>
        
        <?php if($is_home): ?>
            <li class="nav-item">
                <a class="nav-pill-outline" href="javascript:void(0);" onclick="animasiScrollManual('sectionBerita')">Berita</a>
            </li>
            <li class="nav-item">
                <a class="nav-pill-outline" href="javascript:void(0);" onclick="animasiScrollManual('sectionContact')">Our Contact</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-pill-outline" href="<?= $base_url ?>/index.php#sectionBerita">Berita</a>
            </li>
            <li class="nav-item">
                <a class="nav-pill-outline" href="<?= $base_url ?>/index.php#sectionContact">Our Contact</a>
            </li>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['id_user'])): ?>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <li class="nav-item"><a class="nav-pill-outline" href="<?= $base_url ?>/admin/index.php">Dashboard</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-pill-outline" href="<?= $base_url ?>/penyewa/index.php">Booking</a></li>
            <?php endif; ?>
            
            <li class="nav-item dropdown ms-lg-4 mt-3 mt-lg-0">
                <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle p-0" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Akun: <?= htmlspecialchars($_SESSION['nama']) ?>">
                    
                    <?php if(isset($_SESSION['foto']) && !empty($_SESSION['foto'])): ?>
                        <img src="<?= $_SESSION['foto'] ?>" alt="Profile" class="rounded-circle shadow-sm me-2" style="width: 35px; height: 35px; object-fit: cover; border: 2px solid white;" referrerpolicy="no-referrer">
                    <?php else: ?>
                        <div class="rounded-circle d-flex justify-content-center align-items-center fw-bold shadow-sm me-2" style="width: 35px; height: 35px; background-color: white; color: #0d1b2a; border: 2px solid white;">
                            <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    
                    <span class="fw-semibold" style="font-size: 15px;"><?= htmlspecialchars($_SESSION['nama']) ?></span>
                </a>
                
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3 p-2" aria-labelledby="profileDropdown" style="min-width: 230px;">
                    <li class="px-3 py-2 border-bottom mb-2">
                        <div class="d-flex align-items-center gap-3">
                            <?php if(isset($_SESSION['foto']) && !empty($_SESSION['foto'])): ?>
                                <img src="<?= $_SESSION['foto'] ?>" alt="Profile" class="rounded-circle shadow-sm" style="width: 45px; height: 45px; object-fit: cover;" referrerpolicy="no-referrer">
                            <?php else: ?>
                                <div class="rounded-circle bg-birutua d-flex justify-content-center align-items-center text-white fw-bold fs-5 shadow-sm" style="width: 45px; height: 45px; background-color: #0d1b2a;">
                                    <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <div class="text-start">
                                <div class="fw-bold text-birutua" style="line-height: 1.2;"><?= htmlspecialchars($_SESSION['nama']) ?></div>
                                <small class="text-muted"><?= $_SESSION['role'] == 'admin' ? 'Administrator' : 'Penyewa' ?></small>
                            </div>
                        </div>
                    </li>
                    <?php if($_SESSION['role'] != 'admin'): ?>
                        <li><a class="dropdown-item fw-semibold text-birutua rounded-2" href="<?= $base_url ?>/penyewa/riwayat_booking.php">🗓️ Riwayat Booking</a></li>
                    <?php endif; ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item fw-semibold text-danger rounded-2" href="<?= $base_url ?>/auth/logout.php">🚪 Logout</a></li>
                </ul>
            </li>
            
        <?php else: ?>
            <li class="nav-item ms-lg-4 mt-3 mt-lg-0">
                <a class="nav-pill-login-green shadow-sm" href="<?= $base_url ?>/auth/login.php">Login</a>
            </li>
        <?php endif; ?>
        
      </ul>
    </div>
  </div>
</nav>

<script>
function animasiScrollManual(idTarget) {
    var target = document.getElementById(idTarget);
    if (!target) return;

    var navbarHeight = 85; 
    var targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navbarHeight;
    var startPosition = window.pageYOffset;
    var distance = targetPosition - startPosition;
    var duration = 800;
    var start = null;

    function easeInOutQuad(t, b, c, d) {
        t /= d/2;
        if (t < 1) return c/2*t*t + b;
        t--;
        return -c/2 * (t*(t-2) - 1) + b;
    }

    function animation(currentTime) {
        if (start === null) start = currentTime;
        var timeElapsed = currentTime - start;
        var run = easeInOutQuad(timeElapsed, startPosition, distance, duration);
        
        window.scrollTo(0, run);
        
        if (timeElapsed < duration) {
            requestAnimationFrame(animation);
        } else {
            window.scrollTo(0, targetPosition);
        }
    }
    requestAnimationFrame(animation);
}
</script>

<main class="flex-grow-1 d-flex flex-column">