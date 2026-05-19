<?php
// config/database.php

$host     = "localhost";
$dbname   = "db_mini_soccer";
$username = "root"; // Sesuaikan jika username database XAMPP/MySQL kamu berbeda
$password = "";     // Kosongkan jika menggunakan XAMPP default

try {
    // Membuat koneksi menggunakan PDO untuk keamanan ekstra (mencegah SQL Injection)
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Set mode error PDO ke exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Hapus atau comment baris echo di bawah ini jika website sudah berjalan (hanya untuk testing awal)
    // echo "Koneksi database berhasil!";
    
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>