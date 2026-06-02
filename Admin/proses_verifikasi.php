<?php
session_start();

// NYALAKAN SEMUA PESAN ERROR
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cek sesi admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    die("<h1>AKSES DITOLAK: Anda belum login sebagai admin!</h1>");
}

require_once '../Config/database.php';

// PAKSA DATABASE UNTUK TERIAK KALAU ADA ERROR
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_GET['kode']) && isset($_GET['aksi'])) {
    $kode_booking = $_GET['kode'];
    $aksi = $_GET['aksi'];
    $kode_like = $kode_booking . "%"; 

    try {
        $conn->beginTransaction();

        if ($aksi == 'setuju') {
            // Coba update ke Lunas
            $stmt = $conn->prepare("UPDATE booking SET status_booking = 'lunas' WHERE kode_booking LIKE ?");
            $stmt->execute([$kode_like]);
            
            echo "<h1 style='color: green;'>✅ SUKSES UPDATE KE LUNAS!</h1>";
            echo "<p>Kode yang diupdate: <strong>$kode_like</strong></p>";

        } elseif ($aksi == 'tolak') {
            // Coba Tolak
            $stmt_get = $conn->prepare("SELECT id_jadwal FROM booking WHERE kode_booking LIKE ?");
            $stmt_get->execute([$kode_like]);
            $jadwal_terbooking = $stmt_get->fetchAll(PDO::FETCH_COLUMN);
            
            $stmt_update_booking = $conn->prepare("UPDATE booking SET status_booking = 'dibatalkan' WHERE kode_booking LIKE ?");
            $stmt_update_booking->execute([$kode_like]);
            
            if (count($jadwal_terbooking) > 0) {
                $inQuery = implode(',', array_fill(0, count($jadwal_terbooking), '?'));
                $stmt_jadwal = $conn->prepare("UPDATE jadwal SET status = 'tersedia' WHERE id_jadwal IN ($inQuery)");
                $stmt_jadwal->execute($jadwal_terbooking);
            }
            
            echo "<h1 style='color: orange;'>⚠️ SUKSES DITOLAK!</h1>";
            echo "<p>Kode yang dibatalkan: <strong>$kode_like</strong></p>";
        }

        $conn->commit();
        
        // Tombol manual untuk kembali (Sengaja tidak di-redirect otomatis)
        echo "<br><br><a href='index.php' style='padding:10px 20px; background:blue; color:white; text-decoration:none; border-radius:5px;'>Kembali ke Dashboard Admin</a>";

    } catch (Exception $e) {
        $conn->rollBack();
        echo "<div style='background: #ffcccc; padding: 20px; border: 2px solid red;'>";
        echo "<h1 style='color: red;'>❌ GAGAL! ADA ERROR DATABASE:</h1>";
        echo "<h3>" . $e->getMessage() . "</h3>";
        echo "<p>Silakan *copy-paste* pesan error di atas dan kirimkan ke Gemini!</p>";
        echo "</div>";
    }

} else {
    echo "<h1>ERROR: Parameter 'kode' atau 'aksi' tidak ditemukan di URL!</h1>";
}
?>