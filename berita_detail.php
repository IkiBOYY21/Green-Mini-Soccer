<?php
session_start();
require_once 'config/database.php';

// Ambil ID berita dari URL
$id_berita = isset($_GET['id']) ? $_GET['id'] : 0;

// Cari data berita di database berdasarkan ID
$stmt = $conn->prepare("SELECT * FROM berita WHERE id = ?");
$stmt->execute([$id_berita]);
$berita = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika berita tidak ditemukan, kembalikan ke Home
if (!$berita) {
    header("Location: index.php");
    exit;
}

// Memanggil header
include 'includes/header.php'; 
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* 1. Modifikasi Background Halaman Khusus Detail Berita */
    body {
        /* Memadukan warna hijau dengan gambar lapangan sebagai watermark (seperti di referensi) */
        background: #198754 url('<?= $base_url ?>/Assets/images/lapangan/bg_lapangan.png') no-repeat center center fixed !important;
        background-size: cover !important;
        background-blend-mode: multiply !important; /* Membuat gambar menyatu dengan warna hijau */
    }

    /* Memaksa navbar agar transparan dan menyatu dengan background hijau */
    .navbar-custom {
        background-color: transparent !important;
        box-shadow: none !important;
    }

    /* 2. Container Pembungkus */
    .detail-container {
        margin-top: 40px; 
        margin-bottom: 80px;
    }

    /* 3. Tombol Kembali (Kembali ke Home) */
    .btn-kembali {
        background-color: rgba(255, 255, 255, 0.15);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 8px;
        padding: 8px 24px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    .btn-kembali:hover {
        background-color: rgba(255, 255, 255, 0.3);
        color: #ffffff;
        transform: translateX(-5px); /* Animasi geser ke kiri sedikit */
    }

    /* 4. Kartu Artikel Putih */
    .article-card {
        background-color: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 25px 50px rgba(0,0,0,0.3);
    }

    /* 5. Header Artikel (Kategori, Judul, Tanggal) */
    .article-header {
        padding: 50px 40px 30px;
        text-align: center;
    }

    .badge-kategori {
        padding: 8px 24px;
        border-radius: 50px;
        font-weight: 800;
        letter-spacing: 1.5px;
        font-size: 0.85rem;
        margin-bottom: 15px;
        display: inline-block;
    }

    .article-title {
        font-weight: 800;
        color: #0d1b2a;
        font-size: 2.8rem;
        line-height: 1.2;
        margin-bottom: 10px;
        font-family: 'Segoe UI', sans-serif;
    }

    .article-date {
        color: #9ca3af;
        font-size: 0.95rem;
        font-weight: 500;
    }

    /* 6. Gambar Membentang (Full-width inside card) */
    .article-hero-img {
        width: 100%;
        max-height: 450px;
        object-fit: cover;
        border-top: 1px solid #f3f4f6;
        border-bottom: 1px solid #f3f4f6;
    }

    /* 7. Konten Teks */
    .article-body {
        padding: 50px 60px;
        color: #4b5563;
        font-size: 1.15rem;
        line-height: 1.8;
        text-align: justify;
    }

    /* Opsional: Membuat baris pertama tebal jika teksnya pendek seperti di gambar */
    .article-body p:first-child {
        font-weight: 500;
        color: #374151;
    }

    /* Responsif untuk HP */
    @media (max-width: 768px) {
        .article-title { font-size: 2rem; }
        .article-header { padding: 30px 20px 20px; }
        .article-body { padding: 30px 20px; }
    }
</style>

<div class="container detail-container">
    
    <div class="mb-4" data-aos="fade-right">
        <a href="<?= $base_url ?>/index.php#sectionBerita" class="btn-kembali shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="article-card" data-aos="fade-up" data-aos-delay="100">
                
                <div class="article-header">
                    <?php
                        // Menentukan warna badge sesuai kategori
                        $badge_class = '';
                        if ($berita['kategori'] == 'Promo') $badge_class = 'bg-success';
                        elseif ($berita['kategori'] == 'Update') $badge_class = 'bg-primary';
                        else $badge_class = 'bg-warning text-dark';
                    ?>
                    <span class="badge <?= $badge_class ?> badge-kategori shadow-sm">
                        <?= strtoupper(htmlspecialchars($berita['kategori'])) ?>
                    </span>
                    
                    <h1 class="article-title"><?= htmlspecialchars($berita['judul']) ?></h1>
                    <div class="article-date"><?= date('d F Y', strtotime($berita['tanggal'])) ?></div>
                </div>

                <img src="<?= $base_url ?>/Assets/images/berita/<?= htmlspecialchars($berita['gambar']) ?>" alt="<?= htmlspecialchars($berita['judul']) ?>" class="article-hero-img">

                <div class="article-body">
                    <?php
                        /* nl2br akan mengubah "enter" saat Anda mengetik di Admin menjadi paragraf (<br>) yang rapi */
                        echo nl2br(htmlspecialchars($berita['konten']));
                    ?>
                </div>

            </div>
        </div>
    </div>
</div>

<?php 
// Memanggil footer
include 'includes/footer.php'; 
?>