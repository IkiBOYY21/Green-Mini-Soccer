<?php
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'penyewa') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';
$id_user = $_SESSION['id_user'];

// JURUS PAMUNGKAS: Memotong buntut -1 dan -2 lalu menggabungkannya secara paksa
$stmt = $conn->prepare("
    SELECT 
        SUBSTRING_INDEX(b.kode_booking, '-', 2) as kode_gabungan, 
        SUM(b.total_harga) as total_harga, 
        MAX(b.status_booking) as status_booking, 
        MAX(j.tanggal) as tanggal, 
        MIN(j.jam_mulai) as jam_mulai, 
        MAX(j.jam_selesai) as jam_selesai
    FROM booking b
    JOIN jadwal j ON b.id_jadwal = j.id_jadwal
    WHERE b.id_user = ?
    GROUP BY SUBSTRING_INDEX(b.kode_booking, '-', 2)
    ORDER BY MAX(j.tanggal) DESC, MIN(j.jam_mulai) DESC
");
$stmt->execute([$id_user]);
$riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-birutua mb-0">Riwayat Booking Saya</h2>
        <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">Kembali</a>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <?php if (count($riwayat) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted">
                            <tr>
                                <th class="px-4 py-3">Kode Booking & Waktu</th>
                                <th>Total Tagihan</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($riwayat as $row): 
                                $status = trim($row['status_booking']); 
                                
                                if ($status == 'menunggu_pembayaran') {
                                    $badge = '<span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Pembayaran</span>';
                                } elseif ($status == 'menunggu_verifikasi') {
                                    $badge = '<span class="badge bg-info text-dark px-3 py-2 rounded-pill">Menunggu Verifikasi</span>';
                                } elseif (in_array($status, ['dibayar', 'lunas', 'selesai'])) {
                                    $badge = '<span class="badge bg-success px-3 py-2 rounded-pill">Lunas / Sukses</span>';
                                } elseif ($status == 'dibatalkan') {
                                    $badge = '<span class="badge bg-danger px-3 py-2 rounded-pill">Dibatalkan</span>';
                                } else {
                                    $badge = '<span class="badge bg-secondary px-3 py-2 rounded-pill">'.($status ? $status : 'Diproses').'</span>';
                                }
                            ?>
                                <tr>
                                    <td class="px-4 py-3">
                                        <!-- Menampilkan kode gabungan tanpa -1 atau -2 -->
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($row['kode_gabungan']) ?></div>
                                        <small class="text-muted">
                                            📅 <?= date('d M Y', strtotime($row['tanggal'])) ?> | ⏱️ <?= substr($row['jam_mulai'], 0, 5) ?> - <?= substr($row['jam_selesai'], 0, 5) ?>
                                        </small>
                                    </td>
                                    <td class="py-3 text-success fw-bold">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                    <td class="py-3"><?= $badge ?></td>
                                    <td class="text-center">
                                        <?php if ($status == 'menunggu_pembayaran'): ?>
                                            <!-- Mengirim kode gabungan ke halaman pembayaran -->
                                            <a href="pembayaran.php?kode=<?= $row['kode_gabungan'] ?>" class="btn btn-sm btn-hijau rounded-pill shadow-sm fw-bold">Bayar Sekarang</a>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center py-5">Belum ada riwayat booking.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>