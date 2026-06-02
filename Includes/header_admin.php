<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$base_url = "http://localhost/mini-soccer-app"; 

// Proteksi Tambahan: Pastikan yang mengakses file ini benar-benar Admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: $base_url/auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Green Mini Soccer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= $base_url ?>/Assets/css/style.css?v=<?= time(); ?>">
    
    <style>
        /* Memastikan background halaman admin sedikit berbeda (abu-abu sangat terang) agar tidak monoton */
        body { background-color: #f4f6f9; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top shadow-sm py-2 w-100" style="z-index: 1030;">
  <div class="container-fluid px-4 mt-2 mb-2">
    
    <a class="navbar-brand fw-bold text-white fs-4 d-flex align-items-center" href="<?= $base_url ?>/admin/index.php">
        <span class="me-1" style="color: #28a745;">⚽ Green</span> Mini Soccer
        <span class="ms-2 badge bg-danger rounded-pill shadow-sm" style="font-size: 0.65rem; letter-spacing: 1px; vertical-align: middle; font-family: 'Segoe UI', sans-serif;">ADMIN</span>
    </a>
    
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center gap-2 mt-3 mt-lg-0">
        
        <li class="nav-item"><a class="nav-pill-outline" href="<?= $base_url ?>/admin/index.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-pill-outline" href="<?= $base_url ?>/admin/berita.php">Kelola Berita</a></li>
        
        <li class="nav-item me-lg-3"><a class="nav-pill-outline" href="<?= $base_url ?>/index.php" target="_blank">Lihat Web <i class="fas fa-external-link-alt ms-1" style="font-size: 0.8em;"></i></a></li>
        
        <li class="nav-item dropdown mt-3 mt-lg-0 border-start border-secondary ps-lg-3">
            <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle p-0" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                
                <?php if(isset($_SESSION['foto']) && !empty($_SESSION['foto'])): ?>
                    <img src="<?= $_SESSION['foto'] ?>" alt="Profile" class="rounded-circle shadow-sm me-2" style="width: 38px; height: 38px; object-fit: cover; border: 2px solid white;" referrerpolicy="no-referrer">
                <?php else: ?>
                    <div class="rounded-circle d-flex justify-content-center align-items-center fw-bold shadow-sm me-2" style="width: 38px; height: 38px; background-color: white; color: #0d1b2a; border: 2px solid white;">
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
                            <small class="text-muted">Administrator 🛡️</small>
                        </div>
                    </div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item fw-semibold text-danger rounded-2" href="<?= $base_url ?>/auth/logout.php">🚪 Logout</a></li>
            </ul>
        </li>
        
      </ul>
    </div>
  </div>
</nav>

<main class="flex-grow-1 d-flex flex-column">