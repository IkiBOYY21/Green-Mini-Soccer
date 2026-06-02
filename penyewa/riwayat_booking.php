<?php
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'penyewa') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';
$id_user = $_SESSION['id_user'];

// PERBAIKAN SQL: Menambahkan alias 'b.status_booking' agar terbaca jelas
$stmt = $conn->prepare("
    SELECT b.id_booking, b.kode_booking, b.total_harga, b.status_booking, 
           j.tanggal, j.jam_mulai, j.jam_selesai
    FROM booking b
    JOIN jadwal j ON b.id_jadwal = j.id_jadwal
    WHERE b.id_user = ?
    ORDER BY j.tanggal DESC, j.jam_mulai DESC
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
                                <th class="px-4 py-3">Kode Booking</th>
                                <th>Status (Debug)</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($riwayat as $row): 
                                // AMBIL DATA DARI KOLOM 'status_booking'
                                $status = isset($row['status_booking']) ? trim($row['status_booking']) : 'TIDAK_ADA';
                                
                                // LOGIKA BADGE
                                if ($status == 'menunggu_pembayaran') {
                                    $badge = '<span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Pembayaran</span>';
                                } elseif ($status == 'menunggu_verifikasi') {
                                    $badge = '<span class="badge bg-info text-dark px-3 py-2 rounded-pill">Menunggu Verifikasi</span>';
                                } elseif (in_array($status, ['dibayar', 'lunas', 'selesai'])) {
                                    $badge = '<span class="badge bg-success px-3 py-2 rounded-pill">Lunas / Sukses</span>';
                                } elseif ($status == 'dibatalkan') {
                                    $badge = '<span class="badge bg-danger px-3 py-2 rounded-pill">Dibatalkan</span>';
                                } else {
                                    // Tampilkan nilai asli jika tidak terdeteksi
                                    $badge = '<span class="badge bg-secondary px-3 py-2 rounded-pill">'.($status ?: 'NULL/KOSONG').'</span>';
                                }
                            ?>
                                <tr>
                                    <td class="px-4 py-3 fw-bold"><?= htmlspecialchars($row['kode_booking']) ?></td>
                                    <td class="py-3"><?= $badge ?></td>
                                    <td class="text-center">
                                        <?php if ($status == 'menunggu_pembayaran'): ?>
                                            <a href="pembayaran.php?id=<?= $row['id_booking'] ?>" class="btn btn-sm btn-hijau rounded-pill">Bayar Sekarang</a>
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