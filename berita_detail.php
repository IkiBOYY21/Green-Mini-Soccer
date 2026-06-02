<?php
include 'includes/header.php';

// Ambil ID dari URL, default ke 1 jika tidak ada
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Simulasi Database (Nanti bisa diganti dengan query PDO SQL ke tabel 'berita')
$database_berita = [
    1 => [
        'kategori' => 'PROMO',
        'warna_badge' => 'badge-promo', // Sesuai class CSS
        'tanggal' => '15 Februari 2026',
        'judul' => 'Grand Opening Promo!',
        'gambar' => 'https://images.unsplash.com/photo-1518605368461-1e1e38ce7139?q=80&w=1200&auto=format&fit=crop',
        'konten' => '
            <p>Halo sobat Green Mini Soccer! Untuk merayakan pembukaan lapangan baru kami, kami memberikan promo spesial berupa diskon 30% untuk semua pelanggan yang melakukan <em>booking</em> lapangan pada bulan ini.</p>
            <p><strong>Syarat & Ketentuan:</strong></p>
            <ul>
                <li>Berlaku untuk semua jam operasional (Siang & Malam).</li>
                <li>Gunakan kode promo <strong>GRAND30</strong> saat melakukan pembayaran di kasir atau via WhatsApp.</li>
                <li>Promo ini hanya berlaku untuk satu kali pemesanan per akun/tim.</li>
                <li>Promo tidak dapat digabungkan dengan promo lainnya.</li>
            </ul>
            <p>Tunggu apa lagi? Segera cek jadwal kosong di website kami dan amankan slot bermain untuk tim kesayanganmu!</p>
        '
    ],
    2 => [
        'kategori' => 'UPDATE',
        'warna_badge' => 'badge-update',
        'tanggal' => '12 Februari 2026',
        'judul' => 'Jadwal Baru Tersedia Hingga Malam',
        'gambar' => 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?q=80&w=1200&auto=format&fit=crop',
        'konten' => '
            <p>Mendengarkan tingginya antusiasme dari para pemain yang sering kehabisan jam bermain di sore hari, Green Mini Soccer kini resmi memperpanjang jam operasional!</p>
            <p>Mulai minggu ini, kami buka mulai pukul <strong>06:00 WIB pagi hingga pukul 23:00 WIB malam</strong> setiap harinya. Kami juga telah mengupgrade sistem pencahayaan (LED floodlights) di sekeliling lapangan dengan standar internasional untuk memastikan kenyamanan dan visibilitas bola yang maksimal di malam hari.</p>
            <p>Bermain di malam hari kini lebih adem, nyaman, dan tentunya tetap terang benderang. Yuk jadwalkan tanding malam ini!</p>
        '
    ],
    3 => [
        'kategori' => 'EVENT',
        'warna_badge' => 'badge-event',
        'tanggal' => '10 Februari 2026',
        'judul' => 'Turnamen Futsal Bulanan',
        'gambar' => 'https://images.unsplash.com/photo-1511886929837-354d827aae26?q=80&w=1200&auto=format&fit=crop',
        'konten' => '
            <p>Siapkan tim terbaikmu! Green Mini Soccer akan mengadakan turnamen mini soccer amatir bulanan untuk mencari tim terkuat di kota ini.</p>
            <p><strong>Detail Acara:</strong></p>
            <ul>
                <li><strong>Waktu Pelaksanaan:</strong> Setiap hari Minggu di minggu terakhir setiap bulannya.</li>
                <li><strong>Sistem Pertandingan:</strong> Gugur (Knockout phase).</li>
                <li><strong>Biaya Pendaftaran:</strong> Rp 200.000 / Tim.</li>
            </ul>
            <p>Kami telah menyiapkan hadiah berupa piala bergilir, sertifikat, dan uang pembinaan jutaan rupiah untuk Juara 1, Juara 2, dan Juara 3. Untuk pendaftaran, silakan hubungi admin kami melalui menu "Our Contact".</p>
            <p>Buktikan bahwa timmu adalah yang terbaik!</p>
        '
    ]
];

// Cek apakah ID ada di database, jika tidak tampilkan berita ke-1
$berita = isset($database_berita[$id]) ? $database_berita[$id] : $database_berita[1];
?>

<style>
    /* Styling khusus halaman baca berita */
    .article-header-img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .article-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #4b5563;
    }
    .article-content p {
        margin-bottom: 20px;
    }
    .article-content ul {
        margin-bottom: 25px;
    }
    .article-content li {
        margin-bottom: 10px;
    }
</style>

<div class="container py-5 my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <a href="index.php" class="btn btn-outline-secondary mb-4 rounded-pill px-4 fw-bold shadow-sm">
                ← Kembali ke Beranda
            </a>

            <div class="mb-4 text-center">
                <span class="news-badge position-relative top-0 end-0 <?= $berita['warna_badge'] ?> px-3 py-1 mb-3 d-inline-block shadow-sm">
                    <?= $berita['kategori'] ?>
                </span>
                <h1 class="fw-bold text-birutua display-5 mb-3"><?= $berita['judul'] ?></h1>
                <p class="text-muted fw-medium"><i class="bi bi-calendar3"></i> Dipublikasikan pada: <?= $berita['tanggal'] ?></p>
            </div>

            <div class="mb-5" data-aos="zoom-in">
                <img src="<?= $berita['gambar'] ?>" alt="<?= $berita['judul'] ?>" class="article-header-img">
            </div>

            <div class="article-content bg-white p-4 p-md-5 rounded-4 shadow-sm border border-light" data-aos="fade-up">
                <?= $berita['konten'] ?>
            </div>
            
            <hr class="my-5">
            
            <div class="text-center">
                <h4 class="fw-bold text-birutua mb-3">Tertarik bermain di Green Mini Soccer?</h4>
                <a href="auth/login.php" class="btn btn-hijau btn-lg px-5 rounded-pill shadow">Booking Lapangan Sekarang</a>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>