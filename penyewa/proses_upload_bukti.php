<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../includes/koneksi.php'; 

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_booking = $_POST['id_booking'];
    
    $target_dir = "../Assets/images/bukti_bayar/"; 
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = basename($_FILES["bukti_bayar"]["name"]);
    $file_bersih = preg_replace("/[^a-zA-Z0-9.]/", "", $file_name); 
    $file_unik = time() . "_" . $file_bersih; 
    $target_file = $target_dir . $file_unik;
    
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (!getimagesize($_FILES["bukti_bayar"]["tmp_name"])) {
        die("<script>alert('GAGAL: File bukan gambar!'); window.history.back();</script>");
    }

    if ($_FILES["bukti_bayar"]["size"] > 2000000) {
        die("<script>alert('GAGAL: Ukuran terlalu besar (Maks 2MB).'); window.history.back();</script>");
    }

    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        die("<script>alert('GAGAL: Hanya JPG, JPEG, PNG.'); window.history.back();</script>");
    }

    if (move_uploaded_file($_FILES["bukti_bayar"]["tmp_name"], $target_file)) {
                // --- Pastikan variabel $conn digunakan agar sinkron dengan koneksi.php ---
        
        $query = "UPDATE booking SET status_booking = 'menunggu_verifikasi', bukti_bayar = '$file_unik' WHERE id_booking = '$id_booking'";

        // Eksekusi Query
        if (mysqli_query($conn, $query)) {
            // ... (lanjutan kode berhasil)
            echo "<script>
                    alert('Bukti pembayaran berhasil dikirim!');
                    window.location.href = 'riwayat_booking.php';
                  </script>";
        } else {
            $error_sql = mysqli_error($conn);
            die("<script>alert('Gagal Update Database: " . $error_sql . "'); window.history.back();</script>");
        }

    } else {
        die("<script>alert('GAGAL SISTEM: Foto gagal dipindahkan.'); window.history.back();</script>");
    }
} else {
    header("Location: ../index.php");
    exit;
}
?>