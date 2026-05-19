<?php
require_once '../config/database.php';
header('Content-Type: application/json');

if (isset($_GET['tanggal']) && isset($_GET['id_lapangan'])) {
    $tanggal = $_GET['tanggal'];
    $id_lapangan = $_GET['id_lapangan'];

    // Ambil semua jadwal pada tanggal dan lapangan yang dipilih
    $stmt = $conn->prepare("SELECT id_jadwal, jam_mulai, jam_selesai, status FROM jadwal WHERE tanggal = ? AND id_lapangan = ? ORDER BY jam_mulai ASC");
    $stmt->execute([$tanggal, $id_lapangan]);
    $jadwal = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Ambil harga lapangan
    $stmt_lap = $conn->prepare("SELECT harga_per_jam FROM lapangan WHERE id_lapangan = ?");
    $stmt_lap->execute([$id_lapangan]);
    $harga = $stmt_lap->fetchColumn();

    echo json_encode([
        'status' => 'success',
        'harga_per_jam' => $harga,
        'data' => $jadwal
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Parameter tidak lengkap']);
}
?>