<?php
session_start();
include '../includes/koneksi.php'; 

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_booking = $_POST['kode_booking']; 
    $kode_like = $kode_booking . "%"; // Update semua yang berawalan BK-xxx
    
    $target_dir = "../Assets/images/bukti_bayar/"; 
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $file_name = basename($_FILES["bukti_bayar"]["name"]);
    $file_unik = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $file_name); 
    $target_file = $target_dir . $file_unik;
    
    if (move_uploaded_file($_FILES["bukti_bayar"]["tmp_name"], $target_file)) {
        
        // UPDATE BERSAMAAN: BK-xxx-1 dan BK-xxx-2 akan langsung berubah status!
        $query = "UPDATE booking SET status_booking = 'menunggu_verifikasi', bukti_bayar = '$file_unik' WHERE kode_booking LIKE '$kode_like'";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Bukti berhasil dikirim!'); window.location.href = 'riwayat_booking.php';</script>";
        } else {
            die("<script>alert('Error Database: " . mysqli_error($conn) . "'); window.history.back();</script>");
        }
    } else {
        die("<script>alert('Gagal upload file!'); window.history.back();</script>");
    }
}
?>