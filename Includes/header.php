<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Sesuaikan "mini-soccer-app" dengan nama folder project kamu di htdocs/Laragon
$base_url = "http://localhost/mini-soccer-app"; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Mini Soccer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base_url ?>/Assets/css/style.css">
    <style>
        /* Skema Warna Custom */
        :root {
            --hijau-utama: #198754; /* Hijau Bootstrap (Success) */
            --biru-tua: #0d1b2a;    /* Biru sangat gelap */
            --putih: #ffffff;
        }
        body {
            background-color: #f8f9fa; /* Putih sedikit abu agar tidak terlalu menyilaukan */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        /* Custom Navbar */
        .navbar-custom { background-color: var(--biru-tua); }
        .navbar-custom .navbar-brand, 
        .navbar-custom .nav-link { color: var(--putih); }
        .navbar-custom .nav-link:hover { color: var(--hijau-utama); }
        
        /* Custom Buttons & Backgrounds */
        .btn-hijau { background-color: var(--hijau-utama); color: var(--putih); border: none; }
        .btn-hijau:hover { background-color: #146c43; color: var(--putih); }
        .text-hijau { color: var(--hijau-utama); }
        .text-birutua { color: var(--biru-tua); }
        
        /* Hero Section untuk Landing Page */
      .hero-section {
    background: linear-gradient(rgba(13, 27, 42, 0.75), rgba(13, 27, 42, 0.75)), 
                url('<?= $base_url ?>/assets/images/lapangan/bg_lapangan.png') no-repeat center center;
    background-size: cover;
    color: var(--putih);
    padding: 160px 0;
    text-align: center;

}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= $base_url ?>/index.php">
        <span class="text-hijau">⚽ Green</span> Mini Soccer
    </a>
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-toggle="target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/index.php">Beranda</a></li>
        
        <?php if(isset($_SESSION['id_user'])): ?>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/admin/index.php">Dashboard Admin</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/penyewa/index.php">Booking Lapangan</a></li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link btn btn-danger ms-lg-3 px-3 mt-2 mt-lg-0 text-white" href="<?= $base_url ?>/auth/logout.php">Logout</a>
            </li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/auth/login.php">Masuk</a></li>
            <li class="nav-item">
                <a class="nav-link btn btn-hijau ms-lg-3 px-3 mt-2 mt-lg-0 rounded-pill" href="<?= $base_url ?>/auth/register.php">Daftar Sekarang</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="flex-grow-1"></main>