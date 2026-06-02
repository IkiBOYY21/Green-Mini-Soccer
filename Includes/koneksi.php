<?php
// Pengaturan default XAMPP
$host       = "localhost";
$user       = "root";
$password   = "";
$database   = "db_mini_soccer"; 

// Membuat koneksi ke database dengan variabel $conn
$conn = mysqli_connect($host, $user, $password, $database);

// Mengecek apakah koneksi berhasil
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>