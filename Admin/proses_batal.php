<?php
session_start();
// Pastikan path ke database.php sesuai dengan struktur folder Anda
require_once '../Config/database.php'; 

// Keamanan: Cek apakah yang mengakses adalah admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../Auth/login.php");
    exit;
}

if (isset($_POST['batalkan'])) {
    // Menangkap kode_booking (misal: "BK-1780422162")
    $kode_booking_base = $_POST['kode_booking']; 
    $alasan = "Tidak ada pembayaran / Bukti pembayaran tidak valid";

    try {
        // Mulai transaksi database
        $conn->beginTransaction();

        // 1. Cari semua data booking & jadwal yang terhubung dengan kode booking ini
        // Menggunakan LIKE karena di database kode memiliki suffix seperti BK-123-1, BK-123-2
        $stmt = $conn->prepare("SELECT id_booking, id_jadwal FROM booking WHERE kode_booking LIKE ? AND status_booking = 'menunggu_pembayaran'");
        $stmt->execute([$kode_booking_base . '%']);
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($bookings) > 0) {
            foreach ($bookings as $b) {
                $id_booking = $b['id_booking'];
                $id_jadwal = $b['id_jadwal'];

                // 2. Ubah status jadwal menjadi 'tersedia' kembali agar bisa dibooking orang lain
                $stmt_jadwal = $conn->prepare("UPDATE jadwal SET status = 'tersedia' WHERE id_jadwal = ?");
                $stmt_jadwal->execute([$id_jadwal]);

                // 3. Masukkan data ke tabel pembatalan
                $stmt_batal = $conn->prepare("INSERT INTO pembatalan (id_booking, alasan, status_refund) VALUES (?, ?, 'tidak_refund')");
                $stmt_batal->execute([$id_booking, $alasan]);
            }

            // 4. Ubah status di tabel booking menjadi 'dibatalkan'
            $stmt_update_booking = $conn->prepare("UPDATE booking SET status_booking = 'dibatalkan' WHERE kode_booking LIKE ?");
            $stmt_update_booking->execute([$kode_booking_base . '%']);

            // Simpan semua perubahan
            $conn->commit();
            
            echo "<script>
                    alert('Booking berhasil dibatalkan! Jadwal kembali kosong.'); 
                    window.location.href = 'index.php'; 
                  </script>";
        } else {
            echo "<script>
                    alert('Data booking tidak ditemukan atau sudah diproses.'); 
                    window.location.href = 'index.php'; 
                  </script>";
        }

    } catch (Exception $e) {
        // Batalkan perubahan database jika terjadi error
        $conn->rollBack();
        echo "<script>
                alert('Terjadi kesalahan sistem: " . $e->getMessage() . "'); 
                window.location.href = 'index.php'; 
              </script>";
    }
} else {
    header("Location: index.php");
    exit;
}
?>