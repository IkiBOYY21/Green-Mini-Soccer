<?php
require_once '../config/database.php';
header('Content-Type: application/json');

if (isset($_GET['tanggal'])) {
    $tanggal = $_GET['tanggal'];
    $id_lapangan = 1; // Karena hanya ada 1 lapangan

    try {
        // 1. AUTO-GENERATE JADWAL (MENCEGAH ERROR DUPLICATE)
        // Kita gunakan INSERT IGNORE agar jadwal otomatis dibuat di database jika belum ada.
        // Jika jadwal di jam tersebut sudah ada, database akan mengabaikannya (aman dari error).
        for ($i = 6; $i < 24; $i++) {
            $jam_mulai = sprintf("%02d:00:00", $i);
            $jam_selesai = sprintf("%02d:00:00", $i + 1);
            
            $stmt_insert = $conn->prepare("INSERT IGNORE INTO jadwal (id_lapangan, tanggal, jam_mulai, jam_selesai, status) VALUES (?, ?, ?, ?, 'tersedia')");
            $stmt_insert->execute([$id_lapangan, $tanggal, $jam_mulai, $jam_selesai]);
        }

        // 2. AMBIL DATA JADWAL YANG SUDAH PASTI ADA DI DATABASE
        $stmt = $conn->prepare("SELECT id_jadwal, jam_mulai, jam_selesai, status FROM jadwal WHERE id_lapangan = ? AND tanggal = ? ORDER BY jam_mulai ASC");
        $stmt->execute([$id_lapangan, $tanggal]);
        
        $jadwal_dinamis = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Mengambil 2 digit pertama dari jam (contoh "06:00:00" menjadi angka 6)
            $jam = (int)substr($row['jam_mulai'], 0, 2);
            
            // Aturan Harga: 06:00 - 16:00 = 250k | 16:00 - 24:00 = 350k
            $harga = ($jam >= 6 && $jam < 16) ? 250000 : 350000;

            $jadwal_dinamis[] = [
                'id_jadwal'   => $row['id_jadwal'], // Sekarang ID yang dikirim 100% ID asli dari database, bukan 'NEW_...'
                'jam_mulai'   => substr($row['jam_mulai'], 0, 5),
                'jam_selesai' => substr($row['jam_selesai'], 0, 5),
                'harga'       => $harga,
                'status'      => $row['status']
            ];
        }

        // Kirimkan response JSON ke frontend
        echo json_encode(['status' => 'success', 'data' => $jadwal_dinamis]);

    } catch (PDOException $e) {
        // Tangkap error jika terjadi kendala database
        echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Tanggal tidak dipilih']);
}
?>