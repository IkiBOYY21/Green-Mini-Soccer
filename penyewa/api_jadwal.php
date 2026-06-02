<?php
require_once '../config/database.php';
header('Content-Type: application/json');

if (isset($_GET['tanggal'])) {
    $tanggal = $_GET['tanggal'];
    $id_lapangan = 1; // Karena hanya ada 1 lapangan

    // Ambil jadwal yang sudah dibooking pada tanggal tersebut
    $stmt = $conn->prepare("SELECT jam_mulai, id_jadwal FROM jadwal WHERE tanggal = ? AND status = 'dibooking'");
    $stmt->execute([$tanggal]);
    $booked_slots = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $booked_slots[$row['jam_mulai']] = $row['id_jadwal'];
    }

    $jadwal_dinamis = [];
    // Generate jam 06:00 sampai 23:00 (berakhir 24:00)
    for ($i = 6; $i < 24; $i++) {
        $jam_mulai = sprintf("%02d:00:00", $i);
        $jam_selesai = sprintf("%02d:00:00", $i + 1);
        
        // Aturan Harga: 06:00 - 16:00 = 250k | 16:00 - 24:00 = 350k
        $harga = ($i >= 6 && $i < 16) ? 250000 : 350000;

        if (isset($booked_slots[$jam_mulai])) {
            $status = 'dibooking';
            $id_jadwal = $booked_slots[$jam_mulai];
        } else {
            $status = 'tersedia';
            $id_jadwal = 'NEW_' . $jam_mulai; // Tanda ini jam yang belum ada di database
        }

        $jadwal_dinamis[] = [
            'id_jadwal' => $id_jadwal,
            'jam_mulai' => substr($jam_mulai, 0, 5),
            'jam_selesai' => substr($jam_selesai, 0, 5),
            'harga' => $harga,
            'status' => $status
        ];
    }

    echo json_encode(['status' => 'success', 'data' => $jadwal_dinamis]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Tanggal tidak dipilih']);
}
?>