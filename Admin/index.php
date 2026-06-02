<?php
session_start();
// Cek apakah user sudah login dan rolenya adalah admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../Auth/login.php");
    exit;
}

require_once '../Config/database.php';
include '../Includes/header_admin.php';

// 1. Mengambil Data Statistik Dinamis
$tot_booking = $conn->query("SELECT COUNT(*) FROM booking")->fetchColumn();
$tot_pelanggan = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'penyewa'")->fetchColumn();
$pendapatan = $conn->query("SELECT SUM(total_bayar) FROM booking WHERE status_booking = 'lunas'")->fetchColumn();
if (!$pendapatan) $pendapatan = 0;

// 2. PERBAIKAN QUERY PRIORITAS: Menyatukan pesanan jam ganda menjadi 1
$stmt_pending = $conn->prepare("
    SELECT 
        SUBSTRING_INDEX(b.kode_booking, '-', 2) as kode_gabungan, 
        SUM(b.total_bayar) as total_bayar, 
        MAX(b.bukti_bayar) as bukti_bayar, 
        u.nama, 
        MAX(b.tanggal_booking) as tanggal_booking 
    FROM booking b
    JOIN users u ON b.id_user = u.id_user
    WHERE b.status_booking = 'menunggu_verifikasi' 
    AND b.bukti_bayar != '' 
    AND b.bukti_bayar IS NOT NULL
    GROUP BY kode_gabungan, u.nama
    ORDER BY tanggal_booking ASC
");
$stmt_pending->execute();
$pending_verifications = $stmt_pending->fetchAll();

// 3. PERBAIKAN QUERY SEMUA DATA: Menyatukan riwayat transaksi
$stmt_all = $conn->prepare("
    SELECT 
        SUBSTRING_INDEX(b.kode_booking, '-', 2) as kode_gabungan, 
        SUM(b.total_bayar) as total_bayar, 
        MAX(b.status_booking) as status_booking, 
        u.nama, 
        MAX(b.tanggal_booking) as tanggal_booking 
    FROM booking b
    JOIN users u ON b.id_user = u.id_user
    GROUP BY kode_gabungan, u.nama
    ORDER BY tanggal_booking DESC
");
$stmt_all->execute();
$all_bookings = $stmt_all->fetchAll();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-birutua fw-bold">Dashboard Admin</h2>
        <span class="badge bg-hijau px-3 py-2 fs-6">Hai, <?= htmlspecialchars($_SESSION['nama']) ?>!</span>
    </div>
    
    <?php if (isset($_SESSION['pesan'])): ?>
        <?= $_SESSION['pesan'] ?>
        <?php unset($_SESSION['pesan']); ?>
    <?php endif; ?>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-3 text-center">
                <div class="card-body">
                    <h1 class="display-4 mb-3">📅</h1>
                    <h5 class="card-title fw-bold text-birutua">Total Booking</h5>
                    <p class="display-5 text-hijau fw-bold mb-0"><?= number_format($tot_booking, 0, ',', '.') ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-3 text-center">
                <div class="card-body">
                    <h1 class="display-4 mb-3">👥</h1>
                    <h5 class="card-title fw-bold text-birutua">Total User</h5>
                    <p class="display-5 text-hijau fw-bold mb-0"><?= number_format($tot_pelanggan, 0, ',', '.') ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-3 text-center">
                <div class="card-body">
                    <h1 class="display-4 mb-3">💰</h1>
                    <h5 class="card-title fw-bold text-birutua">Pendapatan Lunas</h5>
                    <p class="display-6 text-hijau fw-bold mb-0">Rp <?= number_format($pendapatan, 0, ',', '.') ?></p>
                </div>
            </div>
        </div>
    </div>

    <?php if (count($pending_verifications) > 0): ?>
        <div class="card shadow-sm border-0 rounded-4 border-start border-warning border-5 mb-5">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-warning">⚠️ Menunggu Verifikasi Pembayaran (<?= count($pending_verifications) ?>)</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Booking</th>
                                <th>Nama Penyewa</th>
                                <th>Waktu Pengajuan</th>
                                <th>Total Bayar</th>
                                <th>Bukti Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($pending_verifications as $row): 
                                // Membersihkan kode untuk ID modal (menghapus tanda strip)
                                $modal_id = str_replace('-', '', $row['kode_gabungan']);
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($row['kode_gabungan']) ?></span></td>
                                    <td class="fw-bold"><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= date('d M Y, H:i', strtotime($row['tanggal_booking'])) ?></td>
                                    <td class="fw-bold text-hijau">Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalBukti<?= $modal_id ?>">Lihat Bukti</button>
                                    </td>
                                    <td>
                                        <a href="proses_verifikasi.php?kode=<?= $row['kode_gabungan'] ?>&aksi=setuju" class="btn btn-sm btn-success shadow-sm" onclick="return confirm('Konfirmasi pembayaran ini valid?')">✔ Setujui</a>
                                        <a href="proses_verifikasi.php?kode=<?= $row['kode_gabungan'] ?>&aksi=tolak" class="btn btn-sm btn-danger shadow-sm" onclick="return confirm('Tolak pembayaran ini?')">✖ Tolak</a>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalBukti<?= $modal_id ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Bukti Transfer: <?= htmlspecialchars($row['kode_gabungan']) ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center bg-light">
                                                <img src="../Assets/images/bukti_bayar/<?= htmlspecialchars($row['bukti_bayar']) ?>" alt="Bukti Pembayaran" class="img-fluid rounded shadow-sm" style="max-height: 400px; object-fit: contain;">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-birutua text-white py-3 rounded-top-4">
            <h5 class="mb-0 fw-bold">Semua Transaksi Booking</h5>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Booking</th>
                            <th>Nama Penyewa</th>
                            <th>Tanggal Transaksi</th>
                            <th>Total Tagihan</th>
                            <th>Status Transaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($all_bookings) > 0): ?>
                            <?php $no = 1; foreach ($all_bookings as $row): 
                                $badge_class = '';
                                $status_text = '';
                                switch($row['status_booking']) {
                                    case 'menunggu_pembayaran':
                                        $badge_class = 'bg-warning text-dark';
                                        $status_text = 'Menunggu Pembayaran';
                                        break;
                                    case 'menunggu_verifikasi':
                                        $badge_class = 'bg-info text-dark';
                                        $status_text = 'Menunggu Verifikasi';
                                        break;
                                    case 'lunas':
                                        $badge_class = 'bg-success';
                                        $status_text = 'Lunas';
                                        break;
                                    case 'dibatalkan':
                                        $badge_class = 'bg-danger';
                                        $status_text = 'Dibatalkan';
                                        break;
                                    default:
                                        $badge_class = 'bg-secondary';
                                        $status_text = 'Tidak Diketahui';
                                        break;
                                }
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= htmlspecialchars($row['kode_gabungan']) ?></strong></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= date('d M Y, H:i', strtotime($row['tanggal_booking'])) ?></td>
                                    <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                                    <td><span class="badge <?= $badge_class ?> px-3 py-2"><?= $status_text ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-muted py-4">Belum ada transaksi booking masuk.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include '../Includes/footer.php'; ?>