// Kode di file admin (Misal: admin/konfirmasi.php)
if (isset($_POST['konfirmasi'])) {
    $id_booking = $_POST['id_booking'];
    
    // Update status menjadi lunas
    $query = "UPDATE booking SET status_booking = 'lunas' WHERE id_booking = '$id_booking'";
    mysqli_query($conn, $query);
    
    echo "<script>alert('Pembayaran berhasil dikonfirmasi!'); window.location='dashboard_admin.php';</script>";
}