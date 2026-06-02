<?php
session_start();
// Pastikan hanya admin yang bisa mengakses halaman ini
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../Auth/login.php");
    exit;
}

// Panggil koneksi database
require_once '../Config/database.php';

// Pastikan parameter kode dan aksi tersedia di URL
if (isset($_GET['kode']) && isset($_GET['aksi'])) {
    $kode_booking = $_GET['kode'];
    $aksi = $_GET['aksi'];
    
    // Trik SQL: Tambahkan simbol '%' untuk mencari BK-xxx-1, BK-xxx-2, dst sekaligus
    $kode_like = $kode_booking . "%"; 

    try {
        // Mulai transaksi database agar aman (jika satu gagal, gagal semua)
        $conn->beginTransaction();

        if ($aksi == 'setuju') {
            // JIKA DISETUJUI: Ubah status booking menjadi 'lunas' untuk semua jam
            $stmt = $conn->prepare("UPDATE booking SET status_booking = 'lunas' WHERE kode_booking LIKE ?");
            $stmt->execute([$kode_like]);
            
            // Buat pesan sukses
            $_SESSION['pesan'] = "<div class='alert alert-success shadow-sm rounded-3'>✅ Pembayaran untuk <strong>$kode_booking</strong> berhasil disetujui. Status: Lunas.</div>";
            
        } elseif ($aksi == 'tolak') {
            // JIKA DITOLAK:
            // 1. Ambil id_jadwal yang dibooking ini terlebih dahulu
            $stmt_get = $conn->prepare("SELECT id_jadwal FROM booking WHERE kode_booking LIKE ?");
            $stmt_get->execute([$kode_like]);
            $jadwal_terbooking = $stmt_get->fetchAll(PDO::FETCH_COLUMN);
            
            // 2. Ubah status booking menjadi 'dibatalkan'
            $stmt_update_booking = $conn->prepare("UPDATE booking SET status_booking = 'dibatalkan' WHERE kode_booking LIKE ?");
            $stmt_update_booking->execute([$kode_like]);
            
            // 3. Kembalikan status di tabel 'jadwal' menjadi 'tersedia' agar bisa disewa orang lain
            if (count($jadwal_terbooking) > 0) {
                // Membuat tanda tanya dinamis sejumlah jadwal yang dipesan (misal: ?, ?)
                $inQuery = implode(',', array_fill(0, count($jadwal_terbooking), '?'));
                $stmt_jadwal = $conn->prepare("UPDATE jadwal SET status = 'tersedia' WHERE id_jadwal IN ($inQuery)");
                $stmt_jadwal->execute($jadwal_terbooking);
            }
            
            // Buat pesan peringatan
            $_SESSION['pesan'] = "<div class='alert alert-warning shadow-sm rounded-3'>❌ Pembayaran untuk <strong>$kode_booking</strong> ditolak. Jadwal telah dikosongkan kembali.</div>";
        }

        // Simpan semua perubahan ke database secara permanen
        $conn->commit();

    } catch (Exception $e) {
        // Batalkan semua perubahan jika terjadi error
        $conn->rollBack();
        $_SESSION['pesan'] = "<div class='alert alert-danger shadow-sm rounded-3'>Terjadi kesalahan sistem: " . $e->getMessage() . "</div>";
    }
    
    // Kembalikan admin ke halaman Dashboard
    header("Location: index.php");
    exit;

} else {
    // Jika ada yang mencoba akses file ini secara langsung tanpa klik tombol
    header("Location: index.php");
    exit;
}
?>